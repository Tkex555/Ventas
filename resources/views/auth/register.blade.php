{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('title', 'Crear Cuenta - VentasEcommerce')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 rounded-2xl overflow-hidden shadow-xl border border-gray-200 bg-white">
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-indigo-700 via-blue-700 to-blue-600 text-white p-10">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 rounded-full px-3 py-1 text-xs font-semibold">
                    <i class="fas fa-user-check"></i>
                    Únete Hoy
                </span>
                <h1 class="text-4xl font-bold mt-6 leading-tight">Crea tu cuenta</h1>
                <p class="mt-4 text-blue-100">
                    Regístrate para comprar más rápido, ver tus pedidos y guardar tus direcciones favoritas.
                </p>
            </div>
            <div class="space-y-3 text-sm">
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Proceso de compra ágil</p>
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Seguimiento de órdenes</p>
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Perfil y direcciones guardadas</p>
            </div>
        </div>

        <div class="p-6 sm:p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Crear cuenta</h2>
                <p class="text-gray-500 mt-2">Completa tus datos para empezar.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nombre completo</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                        class="w-full rounded-lg border @error('name') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="Tu nombre">
                    @error('name')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        class="w-full rounded-lg border @error('email') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="tucorreo@ejemplo.com">
                    @error('email')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="w-full rounded-lg border @error('password') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="Crea una contraseña segura">
                    @error('password')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmar contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full rounded-lg border @error('password_confirmation') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="Repite la contraseña">
                    @error('password_confirmation')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition shadow-sm">
                    <i class="fas fa-user-plus text-sm"></i>
                    Crear cuenta ahora
                </button>
            </form>

            <p class="text-sm text-gray-600 mt-6 text-center">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Inicia sesión aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection