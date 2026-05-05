@extends('layouts.app')

@section('title', 'Mis Direcciones')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold">Mis Direcciones</h1>
    <a href="{{ route('addresses.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        <i class="fas fa-plus"></i> Agregar Nueva
    </a>
</div>

@if($addresses->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($addresses as $address)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">{{ ucfirst($address->address_type) }}</p>
                        <h3 class="text-lg font-bold">{{ $address->getFullName() }}</h3>
                    </div>
                    @if($address->is_default)
                        <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded">Predeterminada</span>
                    @endif
                </div>

                <p class="text-gray-700 mb-2">{{ $address->street_address }}</p>
                @if($address->apartment_suite)
                    <p class="text-gray-700 mb-2">{{ $address->apartment_suite }}</p>
                @endif
                <p class="text-gray-700 mb-2">{{ $address->city }}, {{ $address->state_province }} {{ $address->postal_code }}</p>
                <p class="text-gray-700 mb-4">{{ $address->country }}</p>

                @if($address->phone)
                    <p class="text-gray-600 text-sm mb-4">Tel: {{ $address->phone }}</p>
                @endif

                <div class="flex gap-3">
                    <a href="{{ route('addresses.edit', $address) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded text-center hover:bg-blue-700">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('¿Estás seguro?')">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-12">
        <i class="fas fa-map-marker-alt text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl text-gray-500 mb-6">No tienes direcciones guardadas</p>
        <a href="{{ route('addresses.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
            Agregar Primera Dirección
        </a>
    </div>
@endif

@endsection
