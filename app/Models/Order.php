<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = [
        'order_ref','buyer_id','shop_id','status',
        'subtotal','delivery_fee','total_amount',
        'delivery_address','delivery_city','notes',
    ];
    protected function casts(): array {
        return [
            'subtotal'     => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function buyer()   { return $this->belongsTo(User::class, 'buyer_id'); }
    public function shop()    { return $this->belongsTo(Shop::class); }
    public function items()   { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class)->latest(); }
    public function reviews() { return $this->hasMany(Review::class); }

    public static function generateRef(): string {
        return '#' . strtoupper(substr(uniqid('', true), -8));
    }
} 
