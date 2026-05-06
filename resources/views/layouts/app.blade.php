<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tienda Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-bg: #080b1a;
            --brand-surface: #161a33;
            --brand-surface-soft: #231b3f;
            --brand-border: #3a3f74;
            --brand-text: #ede9fe;
            --brand-muted: #c7d2fe;
            --brand-primary: #4f46e5;
            --brand-primary-hover: #6d28d9;
        }

        body {
            background: radial-gradient(circle at 12% 14%, rgba(124, 58, 237, 0.22), transparent 33%),
                        radial-gradient(circle at 88% 22%, rgba(37, 99, 235, 0.22), transparent 33%),
                        radial-gradient(circle at 50% 90%, rgba(76, 29, 149, 0.18), transparent 30%),
                        var(--brand-bg) !important;
            color: var(--brand-text);
        }

        .bg-white,
        .bg-gray-50,
        .bg-gray-100 {
            background-color: var(--brand-surface) !important;
        }

        .border,
        .border-gray-100,
        .border-gray-200,
        .border-gray-300 {
            border-color: var(--brand-border) !important;
        }

        .text-gray-900,
        .text-gray-800,
        .text-gray-700,
        .text-gray-600,
        .text-gray-500,
        .text-gray-400 {
            color: var(--brand-muted) !important;
        }

        .text-blue-600,
        .text-blue-700,
        .text-blue-500 {
            color: #c7d2fe !important;
        }

        .bg-blue-600,
        .bg-blue-700,
        .bg-blue-800 {
            background-color: var(--brand-primary) !important;
        }

        .from-blue-500,
        .from-blue-600,
        .from-blue-700,
        .from-blue-800 {
            --tw-gradient-from: #6d28d9 var(--tw-gradient-from-position) !important;
            --tw-gradient-to: rgb(109 40 217 / 0) var(--tw-gradient-to-position) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
        }

        .via-blue-500,
        .via-blue-600,
        .via-blue-700 {
            --tw-gradient-to: rgb(79 70 229 / 0) var(--tw-gradient-to-position) !important;
            --tw-gradient-stops: var(--tw-gradient-from), #4f46e5 var(--tw-gradient-via-position), var(--tw-gradient-to) !important;
        }

        .to-blue-500,
        .to-blue-600,
        .to-blue-700,
        .to-blue-800,
        .to-blue-900 {
            --tw-gradient-to: #1e3a8a var(--tw-gradient-to-position) !important;
        }

        .hover\:bg-blue-700:hover,
        .hover\:bg-blue-900:hover,
        .hover\:bg-blue-500:hover {
            background-color: var(--brand-primary-hover) !important;
        }

        .bg-gradient-to-r,
        .bg-gradient-to-br {
            filter: saturate(0.9);
        }

        .hover\:text-blue-600:hover,
        .hover\:text-blue-700:hover {
            color: #ddd6fe !important;
        }

        input,
        select,
        textarea {
            background-color: #0f0a1d !important;
            color: #f5f3ff !important;
            border-color: var(--brand-border) !important;
        }

        input::placeholder,
        textarea::placeholder {
            color: #a78bfa !important;
        }

        .shadow-md,
        .shadow-lg,
        .shadow-xl {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45) !important;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 backdrop-blur-md shadow-md border-b border-indigo-200/40"
         style="background: linear-gradient(135deg, rgba(255,255,255,0.92), rgba(238,242,255,0.88));">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-700">
                        <i class="fas fa-shopping-bag"></i> VentasEcommerce
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('products.index') }}" class="text-slate-700 hover:text-indigo-700 font-medium">Productos</a>
                    <a href="{{ route('categories.index') }}" class="text-slate-700 hover:text-indigo-700 font-medium">Categorías</a>
                    <form action="{{ route('products.search') }}" method="GET" class="relative">
                        <input type="text" name="q" placeholder="Buscar..."
                               class="px-4 py-2 border border-indigo-200 bg-white/90 text-slate-800 placeholder:text-slate-500 rounded-lg w-64 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    </form>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-slate-700 hover:text-indigo-700">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            @if(auth()->user()->cart && auth()->user()->cart->items->count() > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                                    {{ auth()->user()->cart->items->count() }}
                                </span>
                            @endif
                        </a>
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button class="text-slate-700 hover:text-indigo-700 flex items-center space-x-2">
                                <i class="fas fa-user"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="open" x-transition class="absolute right-0 mt-1 w-48 bg-white border rounded-lg shadow-lg py-1" x-cloak>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-gray-100">Mis Órdenes</a>
                                <a href="{{ route('addresses.index') }}" class="block px-4 py-2 hover:bg-gray-100">Mis Direcciones</a>
                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-100">Cerrar Sesión</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="text-slate-700 hover:text-indigo-700 font-medium">Iniciar Sesión</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 shadow-sm">Registrarse</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if($message = session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-check-circle"></i> {{ $message }}
            </div>
        @endif
        @if($message = session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">VentasEcommerce</h3>
                    <p class="text-gray-400">Tu tienda online de confianza</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Empresa</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">Sobre Nosotros</a></li>
                        <li><a href="#" class="hover:text-white">Contacto</a></li>
                        <li><a href="#" class="hover:text-white">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Soporte</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">Centro de Ayuda</a></li>
                        <li><a href="#" class="hover:text-white">Preguntas Frecuentes</a></li>
                        <li><a href="#" class="hover:text-white">Política de Privacidad</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Síguenos</h4>
                    <div class="flex space-x-4 text-gray-400">
                        <a href="#" class="hover:text-white"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2026 VentasEcommerce. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
