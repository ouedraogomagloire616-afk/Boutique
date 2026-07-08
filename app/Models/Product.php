<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id','category_id','name','slug','description',
        'price','stock','badge','image_url','avg_rating',
        'review_count','sales_count','is_active',
    ];

    protected function casts(): array {
        return [
            'price'     => 'decimal:2',
            'avg_rating'=> 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Relations
    public function shop()     { return $this->belongsTo(Shop::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function reviews()  { return $this->hasMany(Review::class); }
    public function images()   { return $this->hasMany(ProductImage::class)->orderBy('position'); }
    public function cartItems(){ return $this->hasMany(CartItem::class); }

    // Scopes
    public function scopeActive($q)    { return $q->where('is_active', true); }
    public function scopeInStock($q)   { return $q->where('stock', '>', 0); }
    public function scopeByCategory($q, $slug) {
        return $q->whereHas('category', fn($c) => $c->where('slug', $slug));
    }

    // Recalcule la note moyenne après ajout/suppression d'avis
    public function recalculateRating(): void {
        $avg = $this->reviews()->avg('stars') ?? 0;
        $cnt = $this->reviews()->count();
        $this->update(['avg_rating' => round($avg, 2), 'review_count' => $cnt]);
    }
}
 
