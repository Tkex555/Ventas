<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VentasEcommerce - Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#0b0614] text-white overflow-x-hidden">
    <div class="relative min-h-screen flex items-center justify-center px-6 py-12">
        <div class="absolute inset-0">
            <div class="absolute -top-28 -left-24 w-[30rem] h-[30rem] bg-purple-900/55 blur-3xl rounded-full"></div>
            <div class="absolute top-1/3 -right-16 w-[28rem] h-[28rem] bg-purple-800/40 blur-3xl rounded-full"></div>
            <div class="absolute -bottom-24 left-1/3 w-[24rem] h-[24rem] bg-violet-700/25 blur-3xl rounded-full"></div>
            <div class="absolute top-16 -right-20 w-72 h-72 bg-white/10 blur-3xl rounded-full"></div>
            <div class="absolute bottom-10 -left-24 w-80 h-80 bg-black/60 blur-3xl rounded-full"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#170c2a]/75 via-[#0b0614]/85 to-black"></div>
        </div>

        <div class="relative z-10 w-full max-w-4xl text-center">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-3xl bg-white/10 border border-white/20 shadow-lg mb-8 backdrop-blur-sm">
                <i class="fas fa-shopping-bag text-4xl text-violet-200"></i>
            </div>

            <p class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/20 bg-white/10 text-sm text-violet-100 mb-6 backdrop-blur-sm">
                <i class="fas fa-bolt"></i>
                Plataforma de compras online
            </p>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-tight mb-6">
                Bienvenido a
                <span class="bg-gradient-to-r from-violet-200 via-purple-300 to-indigo-200 bg-clip-text text-transparent">
                    VentasEcommerce
                </span>
            </h1>

            <p class="max-w-2xl mx-auto text-base sm:text-lg text-slate-300 leading-relaxed mb-10">
                Encuentra productos destacados, explora categorías y compra de forma segura.
                Diseñamos esta tienda para que tu experiencia sea rápida, moderna y confiable.
            </p>

            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-800 to-indigo-700 hover:from-purple-700 hover:to-indigo-600 text-white font-bold px-8 py-4 rounded-xl shadow-xl shadow-purple-950/50 transition">
                <i class="fas fa-store"></i>
                Ir a la página principal
            </a>
        </div>
    </div>
</body>
</html>
