<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
     protected $fillable = ['product_id','user_id','order_id','stars','comment','is_verified'];
    protected function casts(): array {
        return ['is_verified'=>'boolean','stars'=>'integer'];
    }
    public function product() { return $this->belongsTo(Product::class); }
    public function user()    { return $this->belongsTo(User::class); }
    public function order()   { return $this->belongsTo(Order::class); }
}
