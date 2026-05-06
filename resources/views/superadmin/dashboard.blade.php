@extends('layouts.app')

@section('title', 'Panel SuperAdmin')

@section('content')
<div class="space-y-8">
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 rounded-2xl p-8 border border-white/10">
        <h1 class="text-3xl font-bold text-white">Panel de SuperAdministrador</h1>
        <p class="text-indigo-100 mt-2">Control total del sistema, seguridad y configuración global.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm">Productos</p>
            <p class="text-3xl font-bold text-white">{{ $stats['products'] }}</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm">Pedidos</p>
            <p class="text-3xl font-bold text-white">{{ $stats['orders'] }}</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm">Usuarios</p>
            <p class="text-3xl font-bold text-white">{{ $stats['users'] }}</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm">Admins</p>
            <p class="text-3xl font-bold text-white">{{ $stats['admins'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Permisos de SuperAdmin</h2>
        <ul class="space-y-2 text-indigo-200">
            @foreach($permissions as $permission)
                <li><i class="fas fa-star mr-2 text-blue-300"></i>{{ $permission }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection

