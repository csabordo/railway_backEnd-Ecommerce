<?php
/** @mixin \Laravel\Sanctum\HasApiTokens */

 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 

class UserController extends Controller
{
    // Register user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'customer',
            // ❌ Removed 'api_token' => Str::random(60)
            'address' => $request->address ?? '',
            'phone' => $request->phone ?? '',
        ]);

        // ✅ FIX 1: Create Sanctum token on successful registration
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'token' => $token, // Return the Sanctum token
            'role' => $user->role
        ], 201);
    }

    // Login user
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        
        // ✅ FIX 2: Create Sanctum token on successful login
        // This is necessary to replace the deprecated method used before.
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token, // Return the Sanctum token
            'role' => $user->role
        ]);
    }
    
    // Profile endpoint (Requires 'auth:sanctum' middleware on route)
    public function profile(Request $request)
    {
        // ✅ FIX 3: Retrieve user directly from the authenticated request
        // The 'auth:sanctum' middleware already validates the token.
        $user = $request->user();

        // This check should not be necessary if the middleware is applied correctly, 
        // but it's a safe fallback.
        if (!$user) { 
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Include cart items using the Eloquent relationship
        $user->load('cartItems.product'); 

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'address' => $user->address,
            'cart_items' => $user->cartItems
        ]);
    }

    // Update shipping details (Requires 'auth:sanctum' middleware on route)
    public function updateShipping(Request $request)
    {
        // ✅ FIX 4: Retrieve user directly from the authenticated request
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);

        $user->update([
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'message' => 'Shipping details updated successfully',
            'address' => $user->address,
            'phone' => $user->phone,
        ]);
    }
}