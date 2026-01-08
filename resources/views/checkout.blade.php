@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Siparişi Tamamla</div>

                <div class="card-body">
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <h5>Sepet Özeti</h5>
                    <ul class="list-group mb-3">
                        @foreach($cartItems as $item)
                            <li class="list-group-item d-flex justify-content-between lh-sm">
                                <div>
                                    <h6 class="my-0">{{ $item->product->name }}</h6>
                                    <small class="text-muted">Adet: {{ $item->quantity }}</small>
                                </div>
                                <span class="text-muted">{{ number_format($item->product->price * $item->quantity, 2) }} TL</span>
                            </li>
                        @endforeach
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Toplam (TL)</span>
                            <strong>{{ number_format($total, 2) }} TL</strong>
                        </li>
                    </ul>

                    <h5>Teslimat Adresi</h5>
                    <form action="{{ route('place.order') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresiniz</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <button class="w-100 btn btn-primary btn-lg" type="submit">Siparişi Onayla</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 