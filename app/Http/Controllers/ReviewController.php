<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
     // GET /api/products/{product}/reviews
    public function index(Request $request, Product $product): JsonResponse {
        $reviews = $product->reviews()
            ->with('user:id,first_name,initials')
            ->orderByDesc('created_at')
            ->paginate($request->get('limit',15));

        $distribution = Review::where('product_id', $product->id)
            ->selectRaw('stars, COUNT(*) as count')
            ->groupBy('stars')->orderByDesc('stars')->get();

        return $this->success([
            'reviews'      => $reviews->items(),
            'distribution' => $distribution,
            'pagination'   => [
                'total'        => $reviews->total(),
                'per_page'     => $reviews->perPage(),
                'current_page' => $reviews->currentPage(),
                'last_page'    => $reviews->lastPage(),
            ],
        ]);
    }

    // POST /api/products/{product}/reviews
    public function store(Request $request, Product $product): JsonResponse {
        $data = $request->validate([
            'stars'   => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();
        abort_if(
            Review::where('product_id',$product->id)->where('user_id',$user->id)->exists(),
            409, 'Vous avez déjà laissé un avis pour ce produit.'
        );

        $isVerified = $user->orders()
            ->whereHas('items', fn($q) => $q->where('product_id',$product->id))
            ->where('status','livré')->exists();

        Review::create([
            'product_id'  => $product->id,
            'user_id'     => $user->id,
            'stars'       => $data['stars'],
            'comment'     => $data['comment'] ?? null,
            'is_verified' => $isVerified,
        ]);

        $product->recalculateRating();
        return $this->success(null, 'Avis publié. Merci !', 201);
    }

    // DELETE /api/reviews/{review}
    public function destroy(Request $request, Review $review): JsonResponse {
        abort_unless($review->user_id === $request->user()->id, 403, 'Non autorisé.');
        $product = $review->product;
        $review->delete();
        $product->recalculateRating();
        return $this->success(null, 'Avis supprimé.');
    }
}
