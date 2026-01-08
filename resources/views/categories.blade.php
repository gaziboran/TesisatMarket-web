@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-4xl font-extrabold mb-10 text-center text-orange-600">Tüm Kategoriler</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($categories as $category)
            <a href="/categories/{{ $category->id }}" class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition p-6 flex flex-col items-center border border-gray-100 hover:border-orange-400 hover:-translate-y-2 hover:scale-105 duration-300">
                @if($category->image)
                    <div class="w-28 h-28 mb-4 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center border-2 border-orange-100 group-hover:border-orange-400 transition">
                        <img src="http://localhost:3001{{ $category->image }}" alt="{{ $category->name }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-300">
                    </div>
                @endif
                <h2 class="font-bold text-xl text-gray-800 group-hover:text-orange-600 transition text-center">{{ $category->name }}</h2>
                @if($category->description)
                    <p class="text-xs text-gray-500 mt-2 text-center">{{ Str::limit($category->description, 50) }}</p>
                @endif
            </a>
        @endforeach
    </div>
</div>
@endsection 