<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return response()->json([
        'success' => true,
        'data' => Product::with('category')->get()
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'is_active' => 'nullable|boolean'
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }

    $product = Product::create([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'image' => $imagePath,
        'price' => $request->price,
        'stock' => $request->stock,
        'is_active' => $request->is_active
    ]);

    return response()->json([
        'success' => true,
        'data' => $product->load('category')
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
{
    return response()->json([
        'success' => true,
        'data' => $product->load('category')
    ]);
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Product $product)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'is_active' => 'nullable|boolean'
    ]);

    if ($request->hasFile('image')) {

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->image = $request->file('image')->store('products', 'public');
    }

    $product->update([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,
        'is_active' => $request->is_active
    ]);

    $product->save();

    return response()->json([
        'success' => true,
        'data' => $product->load('category')
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
{
    if ($product->image) {
        Storage::disk('public')->delete($product->image);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted successfully'
    ]);
}
}
