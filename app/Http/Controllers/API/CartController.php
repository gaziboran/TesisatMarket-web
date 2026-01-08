<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Cart::with('items')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cart = Cart::create($request->all());
        return response()->json($cart, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $cart = Cart::with(['items.product'])
            ->where('userId', $request->user()->id)
            ->first();

        if (!$cart) {
            $cart = Cart::create([
                'userId' => $request->user()->id
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => ['cart' => $cart]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $cart->update($request->all());
        return response()->json($cart);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();
        return response()->json(null, 204);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'productId' => 'required|exists:Product,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->productId);

        // Stok kontrolü
        if ($product->stock < $request->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Yetersiz stok'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $cart = Cart::firstOrCreate(
                ['userId' => $request->user()->id]
            );

            $cartItem = CartItem::updateOrCreate(
                [
                    'cartId' => $cart->id,
                    'productId' => $request->productId
                ],
                [
                    'quantity' => DB::raw('quantity + ' . $request->quantity)
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Ürün sepete eklendi',
                'data' => ['cartItem' => $cartItem]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Bir hata oluştu'
            ], 500);
        }
    }

    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::whereHas('cart', function($query) use ($request) {
            $query->where('userId', $request->user()->id);
        })->findOrFail($id);

        $product = Product::findOrFail($cartItem->productId);

        // Stok kontrolü
        if ($product->stock < $request->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Yetersiz stok'
            ], 400);
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Sepet güncellendi',
            'data' => ['cartItem' => $cartItem]
        ]);
    }

    public function removeItem(Request $request, $id)
    {
        $cartItem = CartItem::whereHas('cart', function($query) use ($request) {
            $query->where('userId', $request->user()->id);
        })->findOrFail($id);

        $cartItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Ürün sepetten kaldırıldı'
        ]);
    }

    public function clear(Request $request)
    {
        $cart = Cart::where('userId', $request->user()->id)->first();
        
        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Sepet temizlendi'
        ]);
    }
}
