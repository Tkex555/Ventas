@extends('layouts.app')

@section('title', 'Detalles de la Orden #' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('orders.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
        ← Volver a Mis Órdenes
    </a>
    <h1 class="text-3xl font-bold">Orden #{{ $order->order_number }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Details -->
    <div class="lg:col-span-2">
        <!-- Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold mb-4">Estado de la Orden</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @php
                    $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                    $currentIndex = array_search($order->status, $statuses);
                @endphp
                
                @foreach($statuses as $index => $status)
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600' }}">
                                @if($index < $currentIndex)
                                    <i class="fas fa-check"></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                        </div>
                        <p class="text-sm font-bold capitalize">{{ str_replace('_', ' ', $status) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Items -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold mb-4">Productos Ordenados</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-start border-b pb-4">
                        <div class="flex-1">
                            <p class="font-bold">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                            <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">${{ number_format($item->unit_price, 2) }} c/u</p>
                            <p class="font-bold">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Addresses -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Shipping Address -->
            @if($order->shippingAddress)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold mb-4">Dirección de Envío</h3>
                    <p class="font-bold">{{ $order->shippingAddress->getFullName() }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->shippingAddress->street_address }}</p>
                    @if($order->shippingAddress->apartment_suite)
                        <p class="text-gray-600 text-sm">{{ $order->shippingAddress->apartment_suite }}</p>
                    @endif
                    <p class="text-gray-600 text-sm">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state_province }} {{ $order->shippingAddress->postal_code }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->shippingAddress->country }}</p>
                    @if($order->shippingAddress->phone)
                        <p class="text-gray-600 text-sm">Tel: {{ $order->shippingAddress->phone }}</p>
                    @endif
                </div>
            @endif

            <!-- Billing Address -->
            @if($order->billingAddress)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold mb-4">Dirección de Facturación</h3>
                    <p class="font-bold">{{ $order->billingAddress->getFullName() }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->billingAddress->street_address }}</p>
                    @if($order->billingAddress->apartment_suite)
                        <p class="text-gray-600 text-sm">{{ $order->billingAddress->apartment_suite }}</p>
                    @endif
                    <p class="text-gray-600 text-sm">{{ $order->billingAddress->city }}, {{ $order->billingAddress->state_province }} {{ $order->billingAddress->postal_code }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->billingAddress->country }}</p>
                    @if($order->billingAddress->phone)
                        <p class="text-gray-600 text-sm">Tel: {{ $order->billingAddress->phone }}</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Payments -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-4">Pagos</h2>
            <div class="space-y-4">
                @forelse($order->payments as $payment)
                    <div class="flex justify-between items-center border-b pb-4">
                        <div>
                            <p class="font-bold capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</p>
                            <p class="text-sm text-gray-600">{{ $payment->created_at->format('d/m/Y H:i') }}</p>
                            @if($payment->transaction_id)
                                <p class="text-xs text-gray-500">ID: {{ $payment->transaction_id }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="font-bold">${{ number_format($payment->amount, 2) }}</p>
                            <p class="text-sm
                                @if($payment->status === 'completed') text-green-600
                                @elseif($payment->status === 'pending') text-yellow-600
                                @elseif($payment->status === 'failed') text-red-600
                                @endif
                            ">
                                {{ ucfirst($payment->status) }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No hay pagos registrados</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div>
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
            <h2 class="text-2xl font-bold mb-6">Resumen</h2>
            
            <div class="space-y-4 mb-6 border-b pb-6">
                <div class="flex justify-between">
                    <span>Fecha de Orden:</span>
                    <span class="font-bold">{{ $order->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Impuesto:</span>
                    <span>${{ number_format($order->tax, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Envío:</span>
                    <span>${{ number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Descuento:</span>
                    <span>-${{ number_format($order->discount, 2) }}</span>
                </div>
            </div>

            <div class="flex justify-between text-2xl font-bold mb-6">
                <span>Total:</span>
                <span class="text-blue-600">${{ number_format($order->total_amount, 2) }}</span>
            </div>

            <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
                <p class="text-sm text-gray-600">
                    <strong>Estado:</strong> 
                    <span class="px-3 py-1 rounded-full text-xs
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

            @if($order->notes)
                <div class="mt-6 pt-6 border-t">
                    <p class="text-sm text-gray-600 mb-2"><strong>Notas:</strong></p>
                    <p class="text-sm text-gray-700">{{ $order->notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
