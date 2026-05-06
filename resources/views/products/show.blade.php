@extends('layouts.app')

@section('title', $product->name . ' - Detalles del Producto')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Product Image -->
    <div>
        <img src="{{ $product->image_url ?? 'https://via.placeholder.com/500' }}" alt="{{ $product->name }}" class="w-full rounded-lg mb-4">
        
        @if($product->images->count() > 0)
            <div class="grid grid-cols-4 gap-2">
                @foreach($product->images as $image)
                    <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75">
                @endforeach
            </div>
        @endif
    </div>

    <!-- Product Details -->
    <div>
        <p class="text-gray-500 mb-2">{{ $product->category->name ?? 'Sin categoría' }}</p>
        <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>
        
        <!-- Rating -->
        @if($averageRating)
            <div class="flex items-center mb-4">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= $averageRating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                @endfor
                <span class="ml-2 text-gray-600">({{ $product->reviews()->where('is_approved', true)->count() }} reseñas)</span>
            </div>
        @endif

        <p class="text-gray-600 mb-6">{{ $product->description }}</p>

        <!-- Price and Stock -->
        <div class="bg-gray-50 p-6 rounded-lg mb-6">
            <p class="text-3xl font-bold text-blue-600 mb-4">${{ number_format($product->price, 2) }}</p>
            
            @if($product->cost)
                <p class="text-sm text-gray-500 mb-4">Costo: ${{ number_format($product->cost, 2) }}</p>
            @endif

            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg font-semibold">
                    Stock: 
                    @if($product->stock > 0)
                        <span class="text-green-600">{{ $product->stock }} disponibles</span>
                    @else
                        <span class="text-red-600">Sin stock</span>
                    @endif
                </span>
            </div>

            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="w-20 px-4 py-2 border rounded-lg">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-bold">
                        <i class="fas fa-shopping-cart"></i> Agregar al Carrito
                    </button>
                </form>
            @else
                <button disabled class="w-full bg-gray-400 text-white py-2 rounded-lg cursor-not-allowed font-bold">
                    Agotado
                </button>
            @endif
        </div>

        <!-- Additional Info -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">SKU</p>
                <p class="font-bold">{{ $product->sku }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">Categoría</p>
                <a href="{{ route('categories.show', $product->category->slug) }}" class="font-bold text-blue-600 hover:underline">
                    {{ $product->category->name }}
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Reviews Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <h2 class="text-2xl font-bold mb-6">Reseñas de Clientes</h2>

        @auth
            <!-- Add Review Form -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h3 class="text-lg font-bold mb-4">Dejar una Reseña</h3>
                
                @if($product->reviews()->where('user_id', auth()->id())->exists())
                    <p class="text-gray-600">Ya has dejado una reseña para este producto</p>
                @else
                    <form action="{{ route('reviews.store', $product) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Calificación</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                                        <i class="fas fa-star text-2xl text-gray-300 hover:text-yellow-400 transition"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Título</label>
                            <input type="text" name="title" maxlength="200" required class="w-full px-4 py-2 border rounded-lg">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Comentario</label>
                            <textarea name="comment" rows="4" maxlength="1000" required class="w-full px-4 py-2 border rounded-lg"></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                            Publicar Reseña
                        </button>
                    </form>
                @endif
            </div>
        @else
            <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg mb-8">
                <p class="text-blue-800">
                    <a href="{{ route('login') }}" class="font-bold underline">Inicia sesión</a> para dejar una reseña
                </p>
            </div>
        @endauth

        <!-- Reviews List -->
        <div class="space-y-6">
            @forelse($product->reviews()->where('is_approved', true)->orderBy('created_at', 'desc')->get() as $review)
                <div class="border-b pb-6">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold">{{ $review->user->name }}</p>
                            <div class="flex items-center gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                                @endfor
                                @if($review->is_verified)
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Compra Verificada</span>
                                @endif
                            </div>
                        </div>
                        <p class="text-sm text-gray-500">{{ $review->created_at->format('d/m/Y') }}</p>
                    </div>
                    <p class="font-bold mb-2">{{ $review->title }}</p>
                    <p class="text-gray-600">{{ $review->comment }}</p>

                    @if(auth()->id() === $review->user_id)
                        <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="mt-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Eliminar</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">No hay reseñas aún. ¡Sé el primero en dejar una reseña!</p>
            @endforelse
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-md sticky top-20">
            <h3 class="text-lg font-bold mb-4">Información de Envío</h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex items-start gap-3">
                    <i class="fas fa-shipping-fast text-blue-600 mt-1"></i>
                    <span>Envío gratis en compras mayores a $50</span>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fas fa-clock text-blue-600 mt-1"></i>
                    <span>Entrega en 24-48 horas</span>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fas fa-undo text-blue-600 mt-1"></i>
                    <span>Devolución gratuita en 30 días</span>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fas fa-lock text-blue-600 mt-1"></i>
                    <span>Compra 100% segura</span>
                </li>
            </ul>
        </div>
    </div>
</div>

@endsection
