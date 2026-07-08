<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ProductController extends Controller
{
     // GET /api/products
    public function index(Request $request): JsonResponse {
        $query = Product::with('category','shop')->active();

        if ($request->filled('cat'))       $query->byCategory($request->cat);
        if ($request->filled('shop_id'))   $query->where('shop_id', $request->shop_id);
        if ($request->filled('in_stock'))  $query->inStock();
        if ($request->filled('price_min')) $query->where('price', '>=', $request->price_min);
        if ($request->filled('price_max')) $query->where('price', '<=', $request->price_max);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($s) =>
                $s->where('name','like',"%$q%")
                  ->orWhereHas('shop', fn($sh) => $sh->where('name','like',"%$q%"))
            );
        }

        $sorts = [
            'price_asc'  => ['price','asc'],
            'price_desc' => ['price','desc'],
            'popular'    => ['sales_count','desc'],
            'rating'     => ['avg_rating','desc'],
        ];
        [$col,$dir] = $sorts[$request->sort ?? ''] ?? ['created_at','desc'];
        $query->orderBy($col, $dir);

        return $this->paginated($query->paginate($request->get('limit',20)), 'products');
    }

    // GET /api/products/{product}
    public function show(Product $product): JsonResponse {
        abort_if(!$product->is_active, 404, 'Produit introuvable.');
        $product->load(['category','shop','images',
            'reviews' => fn($q) => $q->with('user:id,first_name,initials')->latest()->limit(20),
        ]);
        return $this->success($product);
    }

    // GET /api/shops/{shop}/products
    public function byShop(Request $request, int $shopId): JsonResponse {
        $query = Product::with('category')
            ->where('shop_id', $shopId)
            ->active()
            ->orderBy('created_at','desc');
        return $this->paginated($query->paginate($request->get('limit',12)), 'products');
    }

    // POST /api/products  (vendeur)
    public function store(Request $request): JsonResponse {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'Boutique introuvable.');

        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:1',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
            'badge'       => 'nullable|string|max:30',
            'image_url'   => 'nullable|url|max:500',
        ]);

        $product = Product::create(array_merge($data, [
            'shop_id' => $shop->id,
            'slug'    => Str::slug($data['name']).'-'.Str::random(6),
        ]));

        $shop->increment('total_products');

        return $this->success(['id' => $product->id], 'Produit créé.', 201);
    }

    // PUT /api/products/{product}  (vendeur)
    public function update(Request $request, Product $product): JsonResponse {
        abort_unless($product->shop->owner_id === $request->user()->id, 403, 'Non autorisé.');

        $data = $request->validate([
            'name'        => 'sometimes|string|max:200',
            'description' => 'sometimes|nullable|string',
            'price'       => 'sometimes|numeric|min:1',
            'stock'       => 'sometimes|integer|min:0',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'badge'       => 'sometimes|nullable|string|max:30',
            'image_url'   => 'sometimes|nullable|url|max:500',
            'is_active'   => 'sometimes|boolean',
        ]);

        $product->update($data);
        return $this->success(null, 'Produit mis à jour.');
    }

    // DELETE /api/products/{product}  (vendeur — soft delete)
    public function destroy(Request $request, Product $product): JsonResponse {
        abort_unless($product->shop->owner_id === $request->user()->id, 403, 'Non autorisé.');
        $product->update(['is_active' => false]);
        $product->shop->decrement('total_products');
        return $this->success(null, 'Produit supprimé.');
    }
}
