@extends('layouts.app')

@section('title', 'Checkout - Finalizar Compra')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Finalizar Compra</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Checkout Form -->
    <div class="lg:col-span-2">
        <form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
            @csrf

            <!-- Shipping Address -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center">1</span>
                    Dirección de Envío
                </h2>

                @if($addresses->count() > 0)
                    <div class="mb-4">
                        <label class="block mb-2 font-bold">Selecciona una dirección existente:</label>
                        <select name="shipping_address_id" class="w-full px-4 py-2 border rounded-lg mb-4" id="shipping-select" required>
                            <option value="">-- Selecciona una dirección --</option>
                            @foreach($addresses->where('address_type', 'shipping') as $address)
                                <option value="{{ $address->id }}">
                                    {{ $address->getFullName() }} - {{ $address->street_address }}, {{ $address->city }}
                                    @if($address->is_default) (Predeterminada) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <p class="text-gray-600 mb-4">No tienes direcciones guardadas. <a href="{{ route('addresses.create') }}" class="text-blue-600 underline">Crea una nueva</a></p>
                @endif

                <div class="text-sm text-gray-600">
                    <a href="{{ route('addresses.create') }}" class="text-blue-600 underline">Agregar nueva dirección de envío</a>
                </div>
            </div>

            <!-- Billing Address -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center">2</span>
                    Dirección de Facturación
                </h2>

                @if($addresses->count() > 0)
                    <div class="mb-4">
                        <label class="block mb-2 font-bold">Selecciona una dirección:</label>
                        <select name="billing_address_id" class="w-full px-4 py-2 border rounded-lg" id="billing-select" required>
                            <option value="">-- Selecciona una dirección --</option>
                            @foreach($addresses as $address)
                                <option value="{{ $address->id }}">
                                    {{ $address->getFullName() }} - {{ $address->street_address }}, {{ $address->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <!-- Notes -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center">3</span>
                    Notas Adicionales (Opcional)
                </h2>

                <textarea name="notes" rows="4" placeholder="Agrega algún comentario especial para tu orden..." class="w-full px-4 py-2 border rounded-lg"></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-lg hover:bg-green-700 font-bold text-lg">
                Confirmar y Pagar
            </button>
        </form>
    </div>

    <!-- Order Summary -->
    <div>
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
            <h2 class="text-2xl font-bold mb-6">Resumen del Pedido</h2>

            <!-- Items -->
            <div class="space-y-4 mb-6 border-b pb-6">
                @foreach($cart->items as $item)
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="font-bold text-sm">{{ $item->product->name }}</p>
                            <p class="text-xs text-gray-500">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-bold">${{ number_format($item->getSubtotal(), 2) }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Totals -->
            <div class="space-y-3 mb-6">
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
                <div class="border-t pt-3 flex justify-between text-xl font-bold">
                    <span>Total:</span>
                    <span>${{ number_format($cart->total_price + 10, 2) }}</span>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-3">
                    <i class="fas fa-lock text-blue-600"></i> Los pagos son seguros
                </p>
                <p class="text-xs text-gray-600">
                    Aceptamos tarjetas de crédito, débito, PayPal, transferencias bancarias y efectivo.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
