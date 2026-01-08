@extends('layouts.app')

@php
use App\Models\Order;
@endphp

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Siparişlerim</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(count($orders) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Sipariş No</th>
                                        <th>Tarih</th>
                                        <th>Toplam</th>
                                        <th>Durum</th>
                                        <th>İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : '-' }}</td>
                                            <td>{{ number_format($order->total, 2) }} TL</td>
                                            <td>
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
                                            </td>
                                            <td>
                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detay</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="mb-4">Henüz siparişiniz bulunmamaktadır.</p>
                            <a href="{{ route('categories.index') }}" class="btn btn-primary">Alışverişe Başla</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 