@extends('layouts.app')

@php
use App\Models\Order;
@endphp

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Sipariş Detayı #{{ $order->id }}</div>

                <div class="card-body">
                    <div class="mb-4">
                        <h5>Sipariş Bilgileri</h5>
                        <p><strong>Sipariş Tarihi:</strong> {{ $order->createdAt ? $order->createdAt->format('d.m.Y H:i') : '-' }}</p>
                        <p><strong>Sipariş Durumu:</strong> 
                            <span class="badge bg-{{ $order->status === Order::STATUS_COMPLETED ? 'success' : ($order->status === Order::STATUS_PROCESSING ? 'warning' : ($order->status === Order::STATUS_CANCELLED ? 'danger' : 'info')) }}">
                                @if($order->status === Order::STATUS_COMPLETED)
                                    Tamamlandı
                                @elseif($order->status === Order::STATUS_PROCESSING)
                                    İşleniyor
                                @elseif($order->status === Order::STATUS_CANCELLED)
                                    İptal Edildi
                                @else
                                    Beklemede
                                @endif
                            </span>
                        </p>
                        <p><strong>Toplam Tutar:</strong> {{ number_format($order->total, 2) }} TL</p>
                        <p><strong>Teslimat Adresi:</strong> {{ $order->address }}</p>
                    </div>

                    <div class="mb-4">
                        <h5>Sipariş Edilen Ürünler</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ürün</th>
                                        <th>Adet</th>
                                        <th>Birim Fiyat</th>
                                        <th>Toplam</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price, 2) }} TL</td>
                                            <td>{{ number_format($item->price * $item->quantity, 2) }} TL</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($order->status === Order::STATUS_PENDING)
                        <div class="text-center mb-3">
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Siparişi iptal etmek istediğinizden emin misiniz?')">
                                    Siparişi İptal Et
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="text-center">
                        <a href="{{ route('orders') }}" class="btn btn-primary">Siparişlere Dön</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 