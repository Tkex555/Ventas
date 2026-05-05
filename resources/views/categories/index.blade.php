@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold mb-4">Categorías de Productos</h1>
    <p class="text-gray-600">Explora nuestras categorías disponibles</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($categories as $category)
        <a href="{{ route('categories.show', $category->slug) }}" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition group">
            @if($category->image_url)
                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-40 object-cover group-hover:opacity-75 transition">
            @else
                <div class="w-full h-40 bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                    <i class="fas fa-folder text-6xl text-white opacity-50"></i>
                </div>
            @endif
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">{{ $category->name }}</h3>
                <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $category->description }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">{{ $category->products_count }} productos</span>
                    <span class="text-blue-600 group-hover:text-blue-800">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </div>
        </a>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-xl">No hay categorías disponibles</p>
        </div>
    @endforelse
</div>

@endsection
