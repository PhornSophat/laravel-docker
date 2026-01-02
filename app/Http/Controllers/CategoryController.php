<?php

namespace App\Http\Controllers;

use App\Models\Category; // Import the Model
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Get all categories from the database.
     */
    public function getCategories()
    {
        // Equivalent to: SELECT * FROM categories;
        return response()->json(Category::all());
    }

    /**
     * Create a new category in the database.
     */
    public function createCategory(Request $request)
    {
        // Using Mass Assignment to create a record
        $category = Category::create([
            'name' => $request->name
        ]);

        return response()->json([
            "message" => "Category created successfully",
            "data" => $category
        ], 201);
    }

    /**
     * Get a single category by ID.
     */
    public function getCategory($categoryId)
    {
        // FindOrFail throws a 404 error automatically if not found
        $category = Category::findOrFail($categoryId);
        return response()->json($category);
    }

    /**
     * Update an existing category.
     */
    public function updateCategory(Request $request, $categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $category->update($request->all());

        return response()->json([
            "message" => "Update successful",
            "data" => $category
        ]);
    }

    /**
     * Delete a category.
     */
    public function deleteCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $category->delete();

        return response()->json(["message" => "Category $categoryId deleted"]);
    }
}