<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Comment;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $comments = $product->comments()
            ->with('user')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('products.show', compact('product', 'comments'));
    }

    // ... existing code ...
} 