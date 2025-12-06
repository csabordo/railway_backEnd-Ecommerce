<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // ❌ REMOVED: The protected function authenticateUser is no longer needed
    // as we rely on the 'auth:sanctum' middleware on the route.

    // Get all cart items for the authenticated user
    public function index(Request $request)
    {
        // ✅ FIX 1: Get the authenticated user via the middleware
        $user = $request->user();

        // This check should pass if middleware is correct, but is a safe fallback
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $cart = $user->cartItems()->with('product')->get();
        return response()->json($cart);
    }

    // Add an item to the cart or update its quantity
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            // NOTE: Since the frontend sends quantity=1, the backend should handle finding
            // the existing cart item quantity and incrementing it.
            // For simplicity, we'll keep the required quantity field here.
            'quantity' => 'required|integer|min:1' 
        ]);

        // ✅ FIX 2: Get the authenticated user via the middleware
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $cartItem = CartItem::updateOrCreate(
            ['user_id' => $user->id, 'product_id' => $product->id],
            [
                'quantity' => $request->quantity,
                'price' => $product->price, 
            ]
        );

        $cartItem->load('product'); 

        return response()->json([
            'message' => 'Added to cart',
            'item' => $cartItem
        ]);
    }

    // Remove an item from the cart
    public function remove(Request $request, $id)
    {
        // ✅ FIX 3: Get the authenticated user via the middleware
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $item = CartItem::where('user_id', $user->id)
                        ->where('id', $id)
                        ->first();
        
        if (!$item) {
            return response()->json(['message' => 'Item not found or does not belong to user'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Item removed', 'id' => $id]);
    }

    // Optional: Update quantity of a cart item
    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // ✅ FIX 4: Get the authenticated user via the middleware
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $item = CartItem::where('user_id', $user->id)
                        ->where('id', $id)
                        ->first();
        
        if (!$item) {
            return response()->json(['message' => 'Item not found or does not belong to user'], 404);
        }

        $item->quantity = $request->quantity;
        $item->save();

        $item->load('product');

        return response()->json([
            'message' => 'Quantity updated',
            'item' => $item
        ]);
    }
}