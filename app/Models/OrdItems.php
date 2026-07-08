<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdItems extends Model
{
     public $timestamps = false;
    protected $fillable = ['order_id','product_id','product_name','unit_price','quantity','line_total'];
    protected function casts(): array {
        return ['unit_price'=>'decimal:2','line_total'=>'decimal:2'];
    }
    public function order()   { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
}

