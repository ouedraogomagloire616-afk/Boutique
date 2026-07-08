<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Product;
use App\Models\Payement;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
   // GET /api/orders
    public function index(Request $request): JsonResponse {
        $user  = $request->user();
        $query = Order::with('shop:id,name,emoji');

        if ($user->isSeller()) {
            $shop = $user->shop;
            abort_unless($shop, 404, 'Boutique introuvable.');
            $query->where('shop_id', $shop->id)
                  ->with('buyer:id,first_name,last_name');
        } else {
            $query->where('buyer_id', $user->id);
        }

        if ($request->filled('status')) $query->where('status', $request->status);
        $query->orderByDesc('created_at');

        return $this->paginated($query->paginate($request->get('limit',15)), 'orders');
    }

    // GET /api/orders/{order}
    public function show(Request $request, Order $order): JsonResponse {
        $user = $request->user();
        $ok   = $user->isSeller()
            ? ($order->shop->owner_id === $user->id)
            : ($order->buyer_id === $user->id);
        abort_unless($ok, 403, 'Non autorisé.');

        $order->load(['buyer:id,first_name,last_name,phone','shop:id,name,emoji',
                      'items.product:id,image_url','items.product.category:id,emoji',
                      'payment.paymentMethod:id,name,icon']);
        return $this->success($order);
    }

    // POST /api/orders
    public function store(Request $request): JsonResponse {
        $user = $request->user();
        abort_if($user->isSeller(), 403, 'Les vendeurs ne peuvent pas passer de commandes.');

        $data = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.product_id'=> 'required|integer|exists:products,id',
            'items.*.quantity'  => 'required|integer|min:1',
            'payment_method_id' => 'required|integer|exists:payment_methods,id',
            'phone_number'      => 'required|string|max:25',
            'delivery_address'  => 'nullable|string|max:300',
            'delivery_city'     => 'nullable|string|max:80',
            'notes'             => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $subtotal   = 0;
            $deliveryFee= 1500;
            $shopId     = null;
            $lines      = [];

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                abort_unless($product->is_active, 422, "Produit \"{$product->name}\" indisponible.");
                abort_unless($product->stock >= $item['quantity'], 422, "Stock insuffisant pour \"{$product->name}\".");

                if ($shopId === null) $shopId = $product->shop_id;
                abort_unless($shopId === $product->shop_id, 422, 'Tous les articles doivent provenir de la même boutique.');

                $lineTotal  = $product->price * $item['quantity'];
                $subtotal  += $lineTotal;

                $product->decrement('stock', $item['quantity']);
                $product->increment('sales_count', $item['quantity']);

                $lines[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $product->price,
                    'quantity'     => $item['quantity'],
                    'line_total'   => $lineTotal,
                ];
            }

            $total = $subtotal + $deliveryFee;
            $order = Order::create([
                'order_ref'        => Order::generateRef(),
                'buyer_id'         => $user->id,
                'shop_id'          => $shopId,
                'subtotal'         => $subtotal,
                'delivery_fee'     => $deliveryFee,
                'total_amount'     => $total,
                'delivery_address' => $data['delivery_address'] ?? null,
                'delivery_city'    => $data['delivery_city']    ?? null,
                'notes'            => $data['notes']            ?? null,
            ]);

            foreach ($lines as $l) {
                OrderItem::create(array_merge($l, ['order_id' => $order->id]));
            }

            Payment::create([
                'order_id'          => $order->id,
                'payment_method_id' => $data['payment_method_id'],
                'phone_number'      => $data['phone_number'],
                'amount'            => $total,
                'status'            => 'pending',
            ]);

            $shop = $order->shop;
            $shop->increment('total_sales', $total);
            $shop->increment('total_clients');

            // Notifier le vendeur
            Notification::create([
                'user_id' => $shop->owner_id,
                'type'    => 'order',
                'title'   => 'Nouvelle commande !',
                'body'    => "{$user->first_name} {$user->last_name} a passé la commande {$order->order_ref} — ".number_format($total,0,',',' ').' F',
            ]);

            DB::commit();

            return $this->success([
                'order_id'  => $order->id,
                'order_ref' => $order->order_ref,
                'total'     => $total,
            ], 'Commande passée avec succès.', 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->error($e->getMessage(), 422);
        }
    }

    // PUT /api/orders/{order}/status  (vendeur)
    public function updateStatus(Request $request, Order $order): JsonResponse {
        abort_unless($order->shop->owner_id === $request->user()->id, 403, 'Non autorisé.');

        $data = $request->validate([
            'status' => 'required|in:préparé,transit,livré,annulé',
        ]);

        $order->update(['status' => $data['status']]);

        $labels = [
            'transit' => 'est en route vers vous 🚚',
            'livré'   => 'a été livrée avec succès ✅',
            'annulé'  => 'a été annulée.',
        ];

        if (isset($labels[$data['status']])) {
            Notification::create([
                'user_id' => $order->buyer_id,
                'type'    => 'delivery',
                'title'   => 'Commande '.$order->order_ref,
                'body'    => 'Votre commande '.$order->order_ref.' '.$labels[$data['status']],
            ]);
        }

        return $this->success(null, 'Statut mis à jour.');
    }
}
