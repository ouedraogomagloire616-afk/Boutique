<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shop extends Model
{
     use HasFactory;

    protected $fillable = [
        'owner_id','category_id','name','slug','emoji','description',
        'address','city','phone','email','logo_url','banner_url',
        'total_sales','total_products','total_clients','avg_rating',
        'rating_count','is_active','vacation_mode','express_delivery',
    ];

    protected function casts(): array {
        return [
            'is_active'       => 'boolean',
            'vacation_mode'   => 'boolean',
            'express_delivery'=> 'boolean',
            'total_sales'     => 'decimal:2',
            'avg_rating'      => 'decimal:2',
        ];
    }

    // Relations
    public function owner()    { return $this->belongsTo(User::class, 'owner_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function products() { return $this->hasMany(Product::class); }
    public function orders()   { return $this->hasMany(Order::class); }

    // Scopes
    public function scopeActive($q)  { return $q->where('is_active', true); }
    public function scopeByCategory($q, $slug) {
        return $q->whereHas('category', fn($c) => $c->where('slug', $slug));
    }
}

