{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Iniciar Sesión - VentasEcommerce')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 rounded-2xl overflow-hidden shadow-xl border border-gray-200 bg-white">
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 text-white p-10">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 rounded-full px-3 py-1 text-xs font-semibold">
                    <i class="fas fa-shield-alt"></i>
                    Acceso Seguro
                </span>
                <h1 class="text-4xl font-bold mt-6 leading-tight">Bienvenido de nuevo</h1>
                <p class="mt-4 text-blue-100">
                    Inicia sesión para revisar tus pedidos, gestionar direcciones y continuar tus compras.
                </p>
            </div>
            <div class="space-y-3 text-sm">
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Historial de compras</p>
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Checkout más rápido</p>
                <p class="flex items-center gap-3"><i class="fas fa-check-circle"></i> Soporte personalizado</p>
            </div>
        </div>

        <div class="p-6 sm:p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Iniciar sesión</h2>
                <p class="text-gray-500 mt-2">Accede con tu correo y contraseña.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        class="w-full rounded-lg border @error('email') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="tucorreo@ejemplo.com">
                    @error('email')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border @error('password') border-red-400 focus:ring-red-200 @else border-gray-300 focus:ring-blue-200 @enderror px-4 py-3 focus:outline-none focus:ring-4 focus:border-blue-500 transition"
                        placeholder="Ingresa tu contraseña">
                    @error('password')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-4">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        Recordarme
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition shadow-sm">
                    <i class="fas fa-right-to-bracket text-sm"></i>
                    Entrar ahora
                </button>
            </form>

            <p class="text-sm text-gray-600 mt-6 text-center">
                ¿Aún no tienes cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Regístrate aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection