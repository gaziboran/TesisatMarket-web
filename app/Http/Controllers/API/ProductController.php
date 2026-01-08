<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products');

        // Kategori filtresi
        if ($request->has('categoryId')) {
            $query->where('categoryId', $request->categoryId);
        }

        // Arama filtresi
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sıralama
        $sortBy = $request->get('sortBy', 'createdAt');
        $sortOrder = $request->get('sortOrder', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => ['products' => $products]
        ]);
    }

    public function show($id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->first();
            
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ürün bulunamadı'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => ['product' => $product]
        ]);
    }

    public function categories()
    {
        $categories = DB::table('categories')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => ['categories' => $categories]
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $products = DB::table('products')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
            
        return response()->json([
            'status' => 'success',
            'data' => ['products' => $products]
        ]);
    }
} 