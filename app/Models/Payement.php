<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payement extends Model
{
      protected $fillable = [
        'order_id','payment_method_id','phone_number',
        'amount','status','transaction_ref','confirmed_at',
    ];
    protected function casts(): array {
        return ['amount'=>'decimal:2','confirmed_at'=>'datetime'];
    }
    public function order()         { return $this->belongsTo(Order::class); }
    public function paymentMethod() { return $this->belongsTo(PaymentMethod::class); }
}

