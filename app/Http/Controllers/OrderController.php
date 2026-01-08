<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.product'])
            ->where('userId', auth()->id())
            ->orderBy(Order::CREATED_AT, 'desc')
            ->get();

        if (request()->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => ['orders' => $orders]
            ]);
        }

        return view('orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product'])
            ->where('userId', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        if (request()->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => ['order' => $order]
            ]);
        }

        return view('orders.show', compact('order'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:500',
        ]);

        $userId = auth()->id();
        $cartItems = Cart::where('userId', $userId)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            $message = 'Sepetiniz boş olduğu için sipariş oluşturulamaz.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $message], 400);
            }
            return redirect()->route('cart')->with('error', $message);
        }

        // Toplam tutarı hesapla
        $total = $cartItems->sum(function ($item) {
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });

        DB::beginTransaction();

        try {
            // Siparişi oluştur
            $order = Order::create([
                'userId' => $userId,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'address' => $request->address,
            ]);

            // Sepet öğelerini sipariş öğelerine dönüştür
            foreach ($cartItems as $item) {
                if (!$item->product) continue;

                $product = $item->product;

                // Stok kontrolü
                if ($product->stock < $item->quantity) {
                    throw new \Exception($product->name . ' için yeterli stok bulunmamaktadır. Mevcut stok: ' . $product->stock);
                }

                // Stok güncelle
                $product->decrement('stock', $item->quantity);

                // Sipariş öğesini oluştur
                $order->items()->create([
                    'productId' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                    'createdAt' => now(),
                    'updatedAt' => now(),
                ]);
            }

            // Sepeti temizle
            Cart::where('userId', $userId)->delete();

            DB::commit();

            $response = [
                'status' => 'success',
                'message' => 'Siparişiniz başarıyla oluşturuldu.',
                'data' => ['order' => $order->load('items.product')]
            ];

            if ($request->wantsJson()) {
                return response()->json($response, 201);
            }

            return redirect()->route('orders')->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            
            $errorMessage = 'Sipariş oluşturulurken bir hata oluştu: ' . $e->getMessage();
            
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->route('checkout')
                ->with('error', $errorMessage)
                ->withInput();
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED
            ])
        ]);

        $order = Order::where('userId', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        $order->update(['status' => $request->status]);

        $response = [
            'status' => 'success',
            'message' => 'Sipariş durumu güncellendi',
            'data' => ['order' => $order->fresh(['items.product'])]
        ];

        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', $response['message']);
    }

    public function cancel($id)
    {
        $order = Order::findOrFail($id);
        if ($order->userId !== auth()->id()) {
            return redirect()->back()->with('error', 'Bu siparişi iptal etme yetkiniz yok.');
        }
        if ($order->status === 'pending') {
            $order->status = 'cancelled';
            $order->save();
            return redirect()->route('orders')->with('success', 'Sipariş başarıyla iptal edildi.');
        }
        return redirect()->back()->with('error', 'Sadece beklemede olan siparişler iptal edilebilir.');
    }
} 