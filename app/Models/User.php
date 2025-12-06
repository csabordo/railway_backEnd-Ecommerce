<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    // The trait is correctly included and is required for createToken()
    use HasApiTokens, HasFactory; 

    protected $fillable = [
        'name',
        'email',
        'password',
        // ❌ FIX: Remove the deprecated 'api_token' from $fillable
        'role',
        'address',
        'phone',
    ];

    protected $hidden = [
        'password',
        // ❌ FIX: Remove the deprecated 'api_token' from $hidden
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}