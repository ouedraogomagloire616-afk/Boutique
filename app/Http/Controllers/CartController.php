<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItems;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
     // GET /api/cart
    public function index(Request $request): JsonResponse {
        $items = CartItems::with('product.category','product.shop:id,name')
            ->where('user_id', $request->user()->id)
            ->get();

        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $delivery = 1500;

        return $this->success([
            'items'    => $items,
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total'    => $subtotal + $delivery,
            'count'    => $items->count(),
        ]);
    }

    // POST /api/cart
    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'sometimes|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        abort_unless($product->is_active, 422, 'Produit indisponible.');
        abort_unless($product->stock > 0, 422, 'Produit épuisé.');

        $qty = $data['quantity'] ?? 1;

        $item = CartItems::firstOrNew([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        $newQty = ($item->exists ? $item->quantity : 0) + $qty;
        abort_unless($newQty <= $product->stock, 422, 'Stock insuffisant.');

        $item->quantity = $newQty;
        $item->save();

        return $this->success(['cart_item_id' => $item->id], 'Produit ajouté au panier.', 201);
    }

    // PUT /api/cart/{item}
    public function update(Request $request, CartItems $item): JsonResponse {
        abort_unless($item->user_id === $request->user()->id, 403, 'Non autorisé.');
        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        abort_unless($data['quantity'] <= $item->product->stock, 422, 'Stock insuffisant.');
        $item->update(['quantity' => $data['quantity']]);
        return $this->success(null, 'Quantité mise à jour.');
    }

    // DELETE /api/cart/{item}
    public function destroy(Request $request, CartItems $item): JsonResponse {
        abort_unless($item->user_id === $request->user()->id, 403, 'Non autorisé.');
        $item->delete();
        return $this->success(null, 'Article supprimé du panier.');
    }

    // DELETE /api/cart
    public function clear(Request $request): JsonResponse {
        CartItems::where('user_id', $request->user()->id)->delete();
        return $this->success(null, 'Panier vidé.');
    }
}
