@extends('layouts.app')

@section('title', 'Editar Dirección')

@section('content')
<div class="mb-6">
    <a href="{{ route('addresses.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
        ← Volver a Mis Direcciones
    </a>
    <h1 class="text-3xl font-bold">Editar Dirección</h1>
</div>

<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
    <form action="{{ route('addresses.update', $address) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 font-bold">Tipo de Dirección *</label>
                <select name="address_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('address_type') border-red-500 @enderror" required>
                    <option value="shipping" {{ $address->address_type === 'shipping' ? 'selected' : '' }}>Envío</option>
                    <option value="billing" {{ $address->address_type === 'billing' ? 'selected' : '' }}>Facturación</option>
                </select>
                @error('address_type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 font-bold">País *</label>
                <input type="text" name="country" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('country') border-red-500 @enderror" value="{{ old('country', $address->country) }}" required>
                @error('country')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 font-bold">Nombre *</label>
                <input type="text" name="first_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('first_name') border-red-500 @enderror" value="{{ old('first_name', $address->first_name) }}" required>
                @error('first_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 font-bold">Apellido *</label>
                <input type="text" name="last_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('last_name') border-red-500 @enderror" value="{{ old('last_name', $address->last_name) }}" required>
                @error('last_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-bold">Dirección *</label>
            <input type="text" name="street_address" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('street_address') border-red-500 @enderror" value="{{ old('street_address', $address->street_address) }}" required>
            @error('street_address')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-bold">Apartamento, Suite (Opcional)</label>
            <input type="text" name="apartment_suite" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" value="{{ old('apartment_suite', $address->apartment_suite) }}">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 font-bold">Ciudad *</label>
                <input type="text" name="city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('city') border-red-500 @enderror" value="{{ old('city', $address->city) }}" required>
                @error('city')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 font-bold">Estado/Provincia *</label>
                <input type="text" name="state_province" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('state_province') border-red-500 @enderror" value="{{ old('state_province', $address->state_province) }}" required>
                @error('state_province')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 font-bold">Código Postal *</label>
                <input type="text" name="postal_code" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 @error('postal_code') border-red-500 @enderror" value="{{ old('postal_code', $address->postal_code) }}" required>
                @error('postal_code')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 font-bold">Teléfono (Opcional)</label>
                <input type="text" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" value="{{ old('phone', $address->phone) }}">
            </div>
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_default" {{ old('is_default', $address->is_default) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                <span class="ml-2">Establecer como dirección predeterminada</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-bold">
                Guardar Cambios
            </button>
            <a href="{{ route('addresses.index') }}" class="flex-1 bg-gray-300 text-gray-800 py-3 rounded-lg hover:bg-gray-400 font-bold text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection
