@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold mb-4">Nuestros Productos</h1>
    
    <!-- Filters -->
    <div class="bg-white p-4 rounded-lg shadow-md mb-6 flex gap-4">
        <form action="{{ route('products.search') }}" method="GET" class="flex-1">
            <input type="text" name="q" placeholder="Buscar productos..." class="w-full px-4 py-2 border rounded-lg">
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @forelse($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative">
                <img src="{{ $product->image_url ?? 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @if($product->stock > 0 && $product->low_stock_alert && $product->stock < $product->low_stock_alert)
                    <div class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded text-sm">
                        Stock bajo
                    </div>
                @endif
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-500 mb-1">{{ $product->category->name ?? 'Sin categoría' }}</p>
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
            <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">No hay productos disponibles</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
{{ $products->links() }}

@endsection
