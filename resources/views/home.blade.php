@extends('layouts.app')

@section('content')

<div class="hero-section text-white text-center py-5" style="background: url('https://via.placeholder.com/1200x400') no-repeat center center; background-size: cover;">
    <div class="hero-overlay py-5">
        <div class="container animate__animated animate__fadeInDown">
            <h1 class="display-4 font-weight-bold" style="color: #222;">Tesisat Market'e Hoş Geldiniz</h1>
            <p class="lead" style="color: #222;">Kaliteli Ürünler, Uygun Fiyatlar</p>

            <div class="d-flex justify-content-center my-5">
                <div style="background:rgba(255,255,255,0.85); border-radius: 2rem; box-shadow: 0 4px 24px 0 rgba(255,102,0,0.10); padding: 2rem 2.5rem; max-width: 700px; text-align:center; font-size:1.25rem; font-weight:500; color:#444;">
                    <span style="display:inline-block; vertical-align:middle; margin-right:0.5rem; color:#FF6600; font-size:1.7rem;">
                        <i class="fa fa-info-circle"></i>
                    </span>
                    Tesisat Market, tüm tesisat ihtiyaçlarınıza uygun ürünleri bulabileceğiniz güvenilir bir platformdur. <b>Tesisatçı Çağır</b> özelliğiyle acil destek alabilirsiniz. Bu fırsatlardan yararlanmak için hemen üye olun!
                </div>
            </div>
        </div>
    </div>
    </div>

<div class="container mt-5">
    <div class="mb-5 animate__animated animate__fadeInUp">
        <h2 class="section-title">Popüler Kategoriler</h2>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                    @if($category->image)
                            <img src="http://localhost:3001{{ $category->image }}" class="card-img-top" alt="{{ $category->name }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text flex-grow-1">{{ Str::limit($category->description, 100) }}</p>
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-primary mt-auto">Ürünleri Gör</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-5">
        <h2 class="section-title">Öne Çıkan Ürünler</h2>
        <div class="row">
            @foreach($featuredProducts as $product)
                <div class="col-md-3 mb-4">
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                        <div class="card h-100">
                            @if($product->image)
                                <img src="http://localhost:3001{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-dark">{{ $product->name }}</h5>
                                <p class="card-text flex-grow-1 text-muted">{{ Str::limit($product->description, 50) }}</p>
                                <p class="card-text"><strong class="text-orange-600">{{ number_format($product->price, 2) }} TL</strong></p>
                                <form action="{{ route('cart.add') }}" method="POST" class="mt-auto" onclick="event.stopPropagation()">
                                    @csrf
                                    <input type="hidden" name="productId" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">Sepete Ekle</button>
                                </form>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection 