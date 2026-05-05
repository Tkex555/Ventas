@extends('layouts.app')

@section('title', 'Carrito de Compras')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Carrito de Compras</h1>
</div>

@if($cart->items->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold">Producto</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Precio</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Cantidad</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Subtotal</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart->items as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->product->image_url ?? 'https://via.placeholder.com/100' }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                        <div>
                                            <p class="font-bold">{{ $item->product->name }}</p>
                                            <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 px-2 py-1 border rounded">
                                        <button type="submit" class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 font-bold">${{ number_format($item->getSubtotal(), 2) }}</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Continue Shopping -->
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">
                    ← Continuar Comprando
                </a>
            </div>
        </div>

        <!-- Summary -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                <h2 class="text-2xl font-bold mb-6">Resumen del Pedido</h2>
                
                <div class="space-y-4 mb-6 border-b pb-6">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>${{ number_format($cart->total_price, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Envío:</span>
                        <span>$10.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Impuesto:</span>
                        <span>$0.00</span>
                    </div>
                </div>

                <div class="flex justify-between text-2xl font-bold mb-6">
                    <span>Total:</span>
                    <span>${{ number_format($cart->total_price + 10, 2) }}</span>
                </div>

                <a href="{{ route('checkout') }}" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-bold block text-center mb-3">
                    Proceder al Checkout
                </a>

                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full text-red-600 py-2 border border-red-600 rounded-lg hover:bg-red-50">
                        Vaciar Carrito
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="text-center py-12">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl text-gray-500 mb-6">Tu carrito está vacío</p>
        <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
            Ir a Comprar
        </a>
    </div>
@endif

@endsection
