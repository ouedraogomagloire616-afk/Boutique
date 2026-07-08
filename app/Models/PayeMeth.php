<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayeMeth extends Model
{
       public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = ['slug','name','icon','ussd_code','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }
    public function payments() { return $this->hasMany(Payment::class); }
}
