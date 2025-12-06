<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User; // You still need this model, but you won't manually query it
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Place an order
    public function placeOrder(Request $request)
    {
        // ✅ FIX 1: Use the authenticated user retrieved by the 'auth:sanctum' middleware
        // This line only works if the route is protected by 'auth:sanctum'.
        $user = $request->user(); 

        // ❌ You can remove this manual check, as the middleware handles it:
        // if (!$user) return response()->json(['message' => 'Unauthorized'], 401);

        // This check is good practice even with middleware (though should pass):
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated access denied'], 401);
        }

        $cartItems = $user->cartItems()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty. Cannot place order.'], 400);
        }

        // Optional: validate customer details from request
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
        ]);
        
        // ⚠️ Potential Bug Fix: Ensure product price exists and is numeric
        $total = $cartItems->sum(function($item) {
            // Check for missing product or price data which can cause 500 errors
            if (!$item->product || !is_numeric($item->product->price)) {
                 // Throw an exception that will trigger the DB::rollBack() and 500
                 throw new \Exception("Product price missing or invalid for item ID: " . $item->id);
            }
            return $item->product->price * $item->quantity;
        });
        
        // Ensure total is correctly calculated before starting transaction
        // NOTE: The shipping fee calculation from the frontend is NOT included here.
        // The backend should calculate ALL final costs, including shipping, to prevent fraud.

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => $user->id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'total_amount' => $total, // This needs shipping fee added if your logic supports it
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                // ✅ Using create() method here is fine, assuming OrderItem has $fillable set
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->product->price,
                ]);
            }

            // Clear cart
            $user->cartItems()->delete();

            DB::commit();

            return response()->json([
                'message' => 'Order placed successfully',
                'order_id' => $order->id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            // 💡 For debugging purposes, include the error message temporarily
            error_log("Order placement failed: " . $e->getMessage() . " on line " . $e->getLine());
            
            return response()->json([
                'message' => 'Failed to place order',
                'error' => 'A server error occurred during transaction.' // Use a generic error for production
            ], 500);
        }
    }

    // Get order history
    public function history(Request $request)
    {
        // ✅ FIX 2: Use the authenticated user provided by the middleware
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated access denied'], 401);
        }

        $orders = $user->orders()->with('orderItems.product')->get();
        return response()->json($orders);
    }
}