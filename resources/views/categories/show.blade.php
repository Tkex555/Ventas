@extends('layouts.app')

@section('title', $category->name . ' - Categoría')

@section('content')
<div class="mb-8">
    <a href="{{ route('categories.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
        ← Volver a Categorías
    </a>
    <h1 class="text-3xl font-bold mb-2">{{ $category->name }}</h1>
    <p class="text-gray-600">{{ $category->description }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @forelse($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <img src="{{ $product->image_url ?? 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $product->name }}</h3>
                <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $product->description }}</p>
                
                <div class="flex justify-between items-center mb-4">
                    <span class="text-2xl font-bold text-blue-600">${{ number_format($product->price, 2) }}</span>
                    <span class="text-sm text-gray-500">Stock: {{ $product->stock }}</span>
                </div>

                <a href="{{ route('products.show', $product) }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 block text-center">
                    Ver Detalles
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-xl">No hay productos en esta categoría</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
{{ $products->links() }}

@endsection
