<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tienda Analytics')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 font-bold text-slate-900 text-lg tracking-tight">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white text-sm font-extrabold">TA</span>
                <span>Tienda Analytics</span>
            </a>

            <nav class="flex items-center gap-3 sm:gap-5 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="text-slate-600 hover:text-indigo-600 transition">Catálogo</a>

                @auth
                    @php
                        $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                    @endphp
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-indigo-600 transition">
                        <span>Carrito</span>
                        <span class="inline-flex items-center justify-center rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">{{ $cartCount }}</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="text-slate-600 hover:text-indigo-600 transition">Pedidos</a>
                    <a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-indigo-600 transition">Mi cuenta</a>

                    @if (auth()->user()->is_admin)
                        <a href="/admin" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 transition">Admin Filament</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-500 hover:text-rose-600 transition cursor-pointer">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600 transition">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col sm:flex-row items-center justify-between gap-2 px-4 py-6 text-xs text-slate-500 sm:px-6 lg:px-8">
            <p>Tienda Analytics — Laravel + Filament</p>
            <p>Demo: cliente@tienda.test / admin@tienda.test (password)</p>
        </div>
    </footer>
</body>
</html>
