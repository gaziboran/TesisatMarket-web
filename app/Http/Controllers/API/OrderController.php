<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['items.product'])
            ->where('userId', $request->user()->id)
            ->orderBy('createdAt', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => ['orders' => $orders]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string'
        ]);

        $cart = Cart::with(['items.product'])
            ->where('userId', $request->user()->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sepetiniz boş'
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Toplam tutarı hesapla
            $total = 0;
            foreach ($cart->items as $item) {
                $total += $item->product->price * $item->quantity;
            }

            // Sipariş oluştur
            $order = Order::create([
                'userId' => $request->user()->id,
                'status' => 'pending',
                'total' => $total
            ]);

            // Sipariş öğelerini oluştur
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'orderId' => $order->id,
                    'productId' => $item->productId,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    
                ]);

                // Stok güncelle
                $product = Product::find($item->productId);
                $product->stock -= $item->quantity;
                $product->save();
            }

            // Sepeti temizle
            $cart->items()->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sipariş başarıyla oluşturuldu',
                'data' => ['order' => $order->load('items.product')]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Sipariş oluşturulurken bir hata oluştu'
            ], 500);
        }
    }

    public function show(Request $request, Order $order)
    {
        // Siparişin kullanıcıya ait olduğunu kontrol et
        if ($order->userId !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bu siparişi görüntüleme yetkiniz yok'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => ['order' => $order->load('items.product')]
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        // Siparişin kullanıcıya ait olduğunu kontrol et
        if ($order->userId !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bu siparişi güncelleme yetkiniz yok'
            ], 403);
        }

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Sipariş durumu güncellendi',
            'data' => ['order' => $order]
        ]);
    }

    public function cancel(Request $request, Order $order)
    {
        // Siparişin kullanıcıya ait olduğunu kontrol et
        if ($order->userId !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bu siparişi iptal etme yetkiniz yok'
            ], 403);
        }

        // Sadece pending durumundaki siparişler iptal edilebilir
        if ($order->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Bu sipariş artık iptal edilemez'
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Stokları geri ekle
            foreach ($order->items as $item) {
                $product = Product::find($item->productId);
                $product->stock += $item->quantity;
                $product->save();
            }

            // Siparişi iptal et
            $order->update(['status' => 'cancelled']);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sipariş başarıyla iptal edildi'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Sipariş iptal edilirken bir hata oluştu'
            ], 500);
        }
    }
} 