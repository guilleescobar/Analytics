@extends('layouts.app')

@section('title', 'Catálogo de Productos - Tienda Analytics')

@section('content')
<div class="space-y-8">
    <section class="rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 p-6 sm:p-8 text-white shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Explora nuestro catálogo</h1>
        <p class="mt-2 max-w-2xl text-sm sm:text-base text-indigo-100">
            Encuentra productos seleccionados por categoría, rango de precio y disponibilidad en tiempo real.
        </p>

        <form method="GET" action="{{ route('products.index') }}" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Buscar por nombre o descripción..."
                    class="w-full rounded-lg border-0 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-white/60">
            </div>

            <div>
                <select name="category" class="w-full rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-white/60">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <input type="number" step="0.01" min="0" name="min_price" value="{{ $filters['min_price'] }}" placeholder="Min €"
                    class="w-1/2 rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
                <input type="number" step="0.01" min="0" name="max_price" value="{{ $filters['max_price'] }}" placeholder="Max €"
                    class="w-1/2 rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
            </div>

            <div>
                <select name="sort" class="w-full rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-white/60">
                    <option value="newest" @selected($filters['sort'] === 'newest')>Más recientes</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Precio: menor a mayor</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Precio: mayor a menor</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Filtrar
                </button>
            </div>

            <div class="sm:col-span-2 lg:col-span-6 flex flex-wrap items-center justify-between gap-3 pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-indigo-50 cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])
                        class="rounded border-white/40 text-slate-900 focus:ring-white">
                    <span>Solo productos con stock disponible</span>
                </label>

                @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['min_price'] !== null || $filters['max_price'] !== null || $filters['in_stock'])
                    <a href="{{ route('products.index') }}" class="text-xs font-medium text-white underline hover:text-indigo-100">
                        Limpiar filtros
                    </a>
                @endif
            </div>
        </form>
    </section>

    <div class="flex items-center justify-between text-sm text-slate-600">
        <span>Mostrando <strong>{{ $products->total() }}</strong> productos</span>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="text-base font-medium text-slate-700">No se encontraron productos con esos filtros.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Ver todo el catálogo
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3] bg-gradient-to-br from-slate-100 to-indigo-50 p-6 flex items-center justify-center">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="text-center">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white text-indigo-600 font-bold shadow-sm text-lg">
                                    {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                                </span>
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-medium text-slate-700 shadow-sm">
                            {{ $product->category?->name }}
                        </span>
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-base font-semibold text-slate-900 group-hover:text-indigo-600 transition">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </h2>
                        <p class="mt-1.5 line-clamp-2 text-xs text-slate-600 flex-1">
                            {{ $product->description }}
                        </p>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-lg font-bold text-slate-900">{{ number_format((float) $product->price, 2) }} €</span>
                            @if ($product->stock > 0)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    Stock: {{ $product->stock }}
                                </span>
                            @else
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700">
                                    Agotado
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Ver detalle
                            </a>

                            @if ($product->stock > 0)
                                @auth
                                    <form method="POST" action="{{ route('cart.items.store') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                                            + Carrito
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                                        + Carrito
                                    </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div>
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
