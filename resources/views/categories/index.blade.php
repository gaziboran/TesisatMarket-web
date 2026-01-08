@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Kategoriler</div>

                <div class="card-body">
                    <div class="row">
                        @foreach($categories as $category)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 animate__animated animate__fadeInUp">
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
            </div>
        </div>
    </div>
</div>
@endsection 