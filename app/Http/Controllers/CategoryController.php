<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::all();
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // removed webp if not supported
        ], [
            'img.mimes' => 'Invalid image format! Supported formats: jpg, jpeg, png, gif.',
            'img.image' => 'The file must be an image.'
        ]);

        // Check for duplicate category
        $existing = Category::where('name', $data['name'])->first();
        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Category already exists'
            ], 409);
        }

        // Handle image upload
        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('categories', 'public');
        }

        // Add slug
        $data['slug'] = Str::slug($data['name']);

        $category = Category::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'category' => $category
        ]);
    }



    public function show($id)
    {
        return Category::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'img.mimes' => 'Invalid image format! Supported formats: jpg, jpeg, png, gif.',
            'img.image' => 'The file must be an image.'
        ]);

        // Handle image upload
        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('categories', 'public');
        }

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'category' => $category
        ]);
    }



    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Already deleted or not found'
            ], 404);
        }

        // Optional: delete the image from storage
        if ($category->img && file_exists(storage_path('app/public/' . $category->img))) {
            @unlink(storage_path('app/public/' . $category->img));
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
