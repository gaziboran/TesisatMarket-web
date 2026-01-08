<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('userId', auth()->id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            if ($item->product) {
                return $item->product->price * $item->quantity;
            } else {
                return 0;
            }
        });

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'productId' => 'required|exists:Product,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = auth()->id();
        $productId = $request->productId;
        $quantity = $request->quantity;

        // Kullanıcının sepetinde (Cart tablosunda) aynı üründen var mı kontrol et
        $existingCartItem = Cart::where('userId', $userId)
                               ->where('productId', $productId)
                               ->first();

        if ($existingCartItem) {
            // Ürün zaten sepetteyse miktarı artır
            $existingCartItem->quantity += $quantity;
            $existingCartItem->save();
        } else {
            // Ürün sepette yoksa yeni sepet öğesi oluştur (Cart tablosuna yeni kayıt)
            Cart::create([
                'userId' => $userId,
                'productId' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Ürün sepete eklendi.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::findOrFail($id);

        // Kullanıcının bu sepet öğesine sahip olup olmadığını kontrol et
        if ($cartItem->userId !== auth()->id()) {
            return redirect()->route('cart')->with('error', 'Bu işlem için yetkiniz yok.');
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->route('cart')->with('success', 'Sepet güncellendi.');
    }

    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);

        // Kullanıcının bu sepet öğesine sahip olup olmadığını kontrol et
        if ($cartItem->userId !== auth()->id()) {
            return redirect()->route('cart')->with('error', 'Bu işlem için yetkiniz yok.');
        }

        $cartItem->delete();

        return redirect()->route('cart')->with('success', 'Ürün sepetten kaldırıldı.');
    }

    public function checkout()
    {
        $cartItems = Cart::where('userId', auth()->id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Sepetiniz boş.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });

        return view('checkout', compact('cartItems', 'total'));
    }
} 