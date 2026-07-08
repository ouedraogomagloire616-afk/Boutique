<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class connecteurs extends Authenticatable{
     use HasApiTokens, HasFactory;

    protected $fillable = [
        'first_name','last_name','email','phone',
        'password','role','initials','avatar_url','is_active','is_verified',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array {
        return [
            'password'      => 'hashed',
            'is_active'     => 'boolean',
            'is_verified'   => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // Relations
    public function shop()          { return $this->hasOne(Shop::class, 'owner_id'); }
    public function orders()        { return $this->hasMany(Order::class, 'buyer_id'); }
    public function cartItems()     { return $this->hasMany(CartItem::class); }
    public function reviews()       { return $this->hasMany(Review::class); }
    public function notifications() { return $this->hasMany(Notification::class); }

    public function conversations() {
        return Conversation::where('participant_1', $this->id)
            ->orWhere('participant_2', $this->id);
    }

    // Helpers
    public function isSeller(): bool { return $this->role === 'seller'; }
    public function isBuyer():  bool { return $this->role === 'buyer'; }
    public function isAdmin():  bool { return $this->role === 'admin'; }
}

