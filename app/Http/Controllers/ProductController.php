<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return Product::all();
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);
        
        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->inStock = $request->inStock ?? 1;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $safeFileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) 
                            . '.' . $file->getClientOriginalExtension();
            
            // Save file to storage/app/public/products
            $path = $file->storeAs('products', $safeFileName, 'public');
            
            // Store path for public access
            $product->image = '/storage/' . $path;
        }

        $product->save();

        return response()->json($product, 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->name ?? $product->name;
        $product->price = $request->price ?? $product->price;
        $product->description = $request->description ?? $product->description;
        $product->inStock = $request->inStock ?? $product->inStock;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $safeFileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) 
                            . '.' . $file->getClientOriginalExtension();
            
            $path = $file->storeAs('products', $safeFileName, 'public');
            $product->image = '/storage/' . $path;
        }

        $product->save();

        return response()->json($product, 200);
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
