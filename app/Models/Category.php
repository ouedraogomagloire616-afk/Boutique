<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    
 public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = ['slug','label','emoji','bg_color','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }

    public function shops()    { return $this->hasMany(Shop::class); }
    public function products() { return $this->hasMany(Product::class); }
}
