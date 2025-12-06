<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'inStock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'inStock' => 'boolean', // fixed: your table does NOT use "stock"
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
