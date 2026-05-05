@extends('layouts.app')

@section('title', 'Mis Órdenes')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Mis Órdenes</h1>
</div>

@if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Número de Orden</p>
                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Fecha</p>
                        <p class="font-bold">{{ $order->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Estado</p>
                        <p class="font-bold">
                            <span class="px-3 py-1 rounded-full text-sm
                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
                                @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Cantidad de Items</p>
                        <p class="font-bold">{{ $order->items->count() }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total</p>
                        <p class="font-bold text-lg text-blue-600">${{ number_format($order->total_amount, 2) }}</p>
                    </div>
                </div>

                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline">
                    Ver Detalles <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    {{ $orders->links() }}
@else
    <div class="text-center py-12">
        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl text-gray-500 mb-6">No tienes órdenes aún</p>
        <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
            Empezar a Comprar
        </a>
    </div>
@endif

@endsection
