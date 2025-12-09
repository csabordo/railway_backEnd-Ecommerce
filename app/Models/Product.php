<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

   protected $fillable = [
    'name',
    'description',
    'price',
    'image',
    'inStock', // matches your DB
];

protected $casts = [
    'price' => 'decimal:2',
    'inStock' => 'boolean',
];


    /**
     * A product can appear in many cart items.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * A product can appear in many order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class); 
        // fixed: correct class name, no "related:", no typo
    }
}
