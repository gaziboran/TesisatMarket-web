@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2 class="section-title">{{ $category->name }} Kategorisi Ürünleri</h2>
            <p class="text-center text-muted">{{ $category->description }}</p>
        </div>
    </div>

    <div class="row mt-4">
        @forelse($category->products as $product)
            <div class="col-md-3 mb-4">
                <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                    <div class="card h-100 animate__animated animate__fadeInUp">
                        @if($product->image)
                            <img src="http://localhost:3001{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-dark">{{ $product->name }}</h5>
                            <p class="card-text flex-grow-1 text-muted">{{ Str::limit($product->description, 50) }}</p>
                            <p class="card-text"><strong class="text-orange-600">{{ number_format($product->price, 2) }} TL</strong></p>
                            <form action="{{ route('cart.add') }}" method="POST" onclick="event.stopPropagation()">
                                @csrf
                                <input type="hidden" name="productId" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary w-100 mt-auto">Sepete Ekle</button>
                            </form>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info text-center" role="alert">
                    Bu kategoride henüz ürün bulunmamaktadır.
                </div>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Tüm Kategorilere Dön</a>
    </div>
</div>
@endsection 