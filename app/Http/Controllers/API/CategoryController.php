<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return response()->json(['status' => 'success', 'data' => ['categories' => $categories]]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'image' => 'nullable|string'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'image' => $request->image,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori başarıyla oluşturuldu',
            'data' => ['category' => $category]
        ], 201);
    }

    public function show(Category $category)
    {
        return response()->json(['status' => 'success', 'data' => ['category' => $category]]);
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'image' => 'nullable|string'
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
            'image' => $request->image,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori başarıyla güncellendi',
            'data' => ['category' => $category]
        ]);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['status' => 'success', 'message' => 'Kategori başarıyla silindi']);
    }
} 