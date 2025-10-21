<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1️⃣ List all products
    public function index()
    {
        $products = Product::all(); // Fetch all products
        return view('products.index', compact('products'));
    }

    // 2️⃣ Show form to create a new product
    public function create()
    {
        return view('products.create');
    }

    // 3️⃣ Store new product in the database
    public function store(Request $request)
    {
        // Validate only the columns in your schema
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        Product::create($request->only(['name', 'description', 'price', 'quantity']));

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    // 4️⃣ Show a single product
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // 5️⃣ Show form to edit product
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 6️⃣ Update product in the database
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        $product->update($request->only(['name', 'description', 'price', 'quantity']));

        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully!');
    }

    // 7️⃣ Delete product
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}
