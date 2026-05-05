@extends('layouts.app')

@section('title', 'Tienda Online - VentasEcommerce')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16 rounded-lg mb-12">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-4">Bienvenido a VentasEcommerce</h1>
        <p class="text-xl mb-8">Descubre productos de calidad con los mejores precios</p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100">
                Ver Productos
            </a>
            <a href="{{ route('categories.index') }}" class="bg-blue-700 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-900">
                Explorar Categorías
            </a>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="mb-12">
    <h2 class="text-3xl font-bold mb-8">Productos Destacados</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @if(isset($featured) && $featured->count() > 0)
            @foreach($featured as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ $product->image_url ?? 'https://via.placeholder.com/300?text=Producto' }}" alt="{{ $product->name }}" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                        <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $product->description }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-blue-600">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product) }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-gray-500">No hay productos disponibles</p>
        @endif
    </div>
</div>

<!-- Categories Section -->
<div class="mb-12">
    <h2 class="text-3xl font-bold mb-8">Categorías Populares</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse(\App\Models\Category::where('is_active', true)->get() as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg hover:shadow-lg transition text-center">
                <i class="fas fa-folder text-3xl mb-4"></i>
                <h3 class="font-bold text-lg">{{ $category->name }}</h3>
                <p class="text-sm text-blue-100">{{ $category->products()->count() }} productos</p>
            </a>
        @empty
            <p class="text-gray-500">No hay categorías disponibles</p>
        @endforelse
    </div>
</div>

<!-- Features Section -->
<div class="bg-gray-100 py-12 rounded-lg">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-4">
        <div class="text-center">
            <i class="fas fa-shipping-fast text-4xl text-blue-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Envío Rápido</h3>
            <p class="text-gray-600">Entrega en 24-48 horas en la mayoría de localidades</p>
        </div>
        <div class="text-center">
            <i class="fas fa-lock text-4xl text-blue-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Compra Segura</h3>
            <p class="text-gray-600">Tus datos están protegidos con encriptación SSL</p>
        </div>
        <div class="text-center">
            <i class="fas fa-undo text-4xl text-blue-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Devoluciones Fáciles</h3>
            <p class="text-gray-600">30 días de garantía de satisfacción</p>
        </div>
    </div>
</div>

@endsection
