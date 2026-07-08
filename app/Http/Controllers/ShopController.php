<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class ShopController extends Controller
{
   // GET /api/shops
    public function index(Request $request): JsonResponse {
        $query = Shop::with('category')->active();
        if ($request->filled('cat')) $query->byCategory($request->cat);
        if ($request->filled('q'))   $query->where('name','like','%'.$request->q.'%');
        $query->orderByDesc('avg_rating')->orderByDesc('total_sales');
        return $this->paginated($query->paginate($request->get('limit',20)), 'shops');
    }

    // GET /api/shops/{shop}
    public function show(Shop $shop): JsonResponse {
        abort_if(!$shop->is_active, 404, 'Boutique introuvable.');
        $shop->load('category','owner:id,first_name,last_name');
        return $this->success($shop);
    }

    // GET /api/my-shop  (vendeur)
    public function myShop(Request $request): JsonResponse {
        $shop = $request->user()->shop()->with('category')->first();
        abort_unless($shop, 404, 'Boutique introuvable.');
        return $this->success($shop);
    }

    // PUT /api/my-shop  (vendeur)
    public function update(Request $request): JsonResponse {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'Boutique introuvable.');

        $data = $request->validate([
            'name'            => 'sometimes|string|max:100',
            'description'     => 'sometimes|nullable|string',
            'address'         => 'sometimes|nullable|string|max:200',
            'city'            => 'sometimes|nullable|string|max:80',
            'phone'           => 'sometimes|nullable|string|max:25',
            'logo_url'        => 'sometimes|nullable|url|max:500',
            'vacation_mode'   => 'sometimes|boolean',
            'express_delivery'=> 'sometimes|boolean',
        ]);

        $shop->update($data);
        return $this->success(null, 'Boutique mise à jour.');
    }
}
