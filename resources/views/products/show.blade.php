@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="mb-4 p-3 bg-info bg-opacity-10 rounded">
                <span class="d-block mb-1"><i class="fa fa-phone"></i> <strong>İletişim:</strong> 05523348343</span>
                <span class="d-block"><strong>Sahibi:</strong> MEHMET REŞAT BORAN</span>
            </div>
            <h5 class="mb-3">Özellikler</h5>
            <ul class="list-unstyled mb-4">
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Orijinal Ürün</li>
                <li class="mb-2"><i class="fa fa-shield-alt text-primary me-2"></i> 2 Yıl Garanti</li>
                <li class="mb-2"><i class="fa fa-truck text-info me-2"></i> Ücretsiz Kargo</li>
            </ul>
        </div>
        <div class="col-md-6">
            @if($product->image)
                <img src="http://localhost:3001{{ $product->image }}" class="img-fluid rounded" alt="{{ $product->name }}">
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h1 class="mb-4">{{ $product->name }}</h1>
            <p class="text-muted mb-4">{{ $product->description }}</p>
            <h3 class="text-orange-600 mb-4">{{ number_format($product->price, 2) }} TL</h3>
            
            <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                @csrf
                <input type="hidden" name="productId" value="{{ $product->id }}">
                <div class="input-group mb-3" style="max-width: 200px;">
                    <input type="number" name="quantity" value="1" min="1" class="form-control">
                    <button type="submit" class="btn btn-primary">Sepete Ekle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Yorumlar Bölümü -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Ürün Yorumları</h3>
            
            @auth
                <form action="{{ route('comments.store') }}" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="productId" value="{{ $product->id }}">
                    <div class="form-group">
                        <textarea name="comment" class="form-control" rows="3" placeholder="Yorumunuzu yazın..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Yorum Yap</button>
                </form>
            @else
                <div class="alert alert-info">
                    Yorum yapabilmek için lütfen <a href="{{ route('login') }}">giriş yapın</a>.
                </div>
            @endauth

            <div class="comments-section">
                @forelse($comments as $comment)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="card-subtitle text-muted">{{ $comment->user->username }}</h6>
                                <small class="text-muted">{{ $comment->timestamp->format('d.m.Y H:i') }}</small>
                            </div>
                            <p class="card-text">{{ $comment->comment }}</p>
                            
                            @if($comment->adminReply)
                                <div class="admin-reply mt-3 p-3 bg-light rounded">
                                    <h6 class="text-primary mb-2">Admin Yanıtı:</h6>
                                    <p class="mb-0">{{ $comment->adminReply }}</p>
                                    <small class="text-muted">{{ $comment->reply_date->format('d.m.Y H:i') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">
                        Bu ürün için henüz yorum yapılmamış.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection 