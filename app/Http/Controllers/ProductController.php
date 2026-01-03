<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products with their categories.
     */
    public function getProducts()
    {
        // with('category') brings the category object inside each product
        return response()->json(Product::with('category')->get());
    }

    /**
     * Store a new product.
     */
    public function createProduct(Request $request)
    {
        // Authorization: Check if user has permission to create products
        abort_unless(auth()->user()->can('products.create'), 403, 'Unauthorized to create products');

        // Simple validation to ensure data is correct
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string'
        ]);

        $product = Product::create($validated);
        
        return response()->json($product, 201);
    }

    /**
     * Get a specific product.
     */
    public function getProduct($productId)
    {
        $product = Product::with('category')->findOrFail($productId);
        return response()->json($product);
    }

    /**
     * Update a product.
     */
    public function updateProduct(Request $request, $productId)
    {
        // Authorization: Check if user has permission to update products
        abort_unless(auth()->user()->can('products.update'), 403, 'Unauthorized to update products');

        $product = Product::findOrFail($productId);
        $product->update($request->all());

        return response()->json($product);
    }

    /**
     * Delete a product.
     */
    public function deleteProduct($productId)
    {
        // Authorization: Check if user has permission to delete products
        abort_unless(auth()->user()->can('products.delete'), 403, 'Unauthorized to delete products');

        $product = Product::findOrFail($productId);
        $product->delete();

        return response()->json(["message" => "Product deleted successfully"]);
    }

    /**
     * Extra: Get products by Category ID
     */
    public function getByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)->get();
        return response()->json($products);
    }
}