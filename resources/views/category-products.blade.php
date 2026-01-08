@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    <div class="flex items-center mb-8">
        <a href="{{ route('categories.index') }}" class="flex items-center text-orange-600 font-semibold hover:underline hover:text-orange-800 transition mr-4">
            <svg class="w-6 h-6 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            Kategorilere Dön
        </a>
        <h1 class="text-3xl md:text-4xl font-extrabold text-orange-600 ml-2">{{ $category->name }} Kategorisi</h1>
    </div>
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                    <div class="card h-100 group">
                        @if($product->image)
                            <div class="w-full h-44 mb-4 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                                <img src="http://localhost:3001{{ $product->image }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h3 class="font-semibold text-lg mb-1 text-gray-800 group-hover:text-orange-600 transition">{{ $product->name }}</h3>
                            <p class="text-gray-500 text-sm mb-4">{{ Str::limit($product->description, 80) }}</p>
                            <div class="flex justify-between items-center mt-auto">
                                <span class="text-xl font-bold text-orange-600">{{ number_format($product->price, 2) }} TL</span>
                                <button class="btn-primary px-4 py-2 rounded-lg font-semibold shadow hover:bg-orange-600 hover:text-white transition" onclick="event.stopPropagation(); addToCart({{ $product->id }})">Sepete Ekle</button>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center text-gray-500 text-lg mt-10">Bu kategoride ürün bulunmamaktadır.</div>
    @endif
</div>
<script>
    function addToCart(productId) {
        fetch('http://localhost:3001/api/cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                productId: productId,
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Ürün sepete eklendi');
            } else if (data.message && data.message.includes('Unauthenticated')) {
                alert('Lütfen giriş yapın!');
                window.location.href = '/login';
            } else {
                alert(data.message || 'Bir hata oluştu');
            }
        })
        .catch(error => {
            alert('Bir hata oluştu');
        });
    }
</script>
@endsection 