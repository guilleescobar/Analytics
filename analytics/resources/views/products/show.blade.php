@extends('layouts.app')

@section('title', $product->name . ' - Tienda Analytics')

@section('content')
<div class="space-y-10">
    <nav class="text-xs text-slate-500 flex items-center gap-2">
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Catálogo</a>
        <span>/</span>
        @if ($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">
                {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-slate-800 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
        <div class="aspect-square rounded-xl bg-gradient-to-br from-slate-100 to-indigo-50 flex items-center justify-center overflow-hidden">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <span class="inline-flex h-24 w-24 items-center justify-center rounded-2xl bg-white text-indigo-600 font-extrabold shadow text-3xl">
                    {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                </span>
            @endif
        </div>

        <div class="flex flex-col justify-between space-y-6">
            <div>
                <span class="inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                    {{ $product->category?->name }}
                </span>

                <h1 class="mt-3 text-3xl font-bold text-slate-900">{{ $product->name }}</h1>

                <p class="mt-4 text-3xl font-extrabold text-indigo-600">
                    {{ number_format((float) $product->price, 2) }} €
                </p>

                <div class="mt-4">
                    @if ($product->stock > 0)
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Disponible ({{ $product->stock }} en stock)
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                            Agotado temporalmente
                        </span>
                    @endif
                </div>

                <p class="mt-6 text-sm leading-relaxed text-slate-600">
                    {{ $product->description }}
                </p>
            </div>

            @if ($product->stock > 0)
                @auth
                    <form method="POST" action="{{ route('cart.items.store') }}" class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-100">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <label for="quantity" class="text-sm font-medium text-slate-700">Cantidad:</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1"
                            class="w-20 rounded-lg border border-slate-300 px-3 py-2 text-sm text-center focus:border-indigo-500 focus:outline-none">

                        <button type="submit" class="flex-1 rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                            Añadir al carrito
                        </button>
                    </form>
                @else
                    <div class="pt-4 border-t border-slate-100">
                        <a href="{{ route('login') }}" class="inline-block w-full rounded-lg bg-indigo-600 px-6 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-500 transition">
                            Inicia sesión para añadir al carrito
                        </a>
                    </div>
                @endauth
            @endif
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-slate-900">Productos relacionados</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $related)
                    <a href="{{ route('products.show', $related) }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition">
                        <p class="text-xs font-medium text-indigo-600">{{ $related->category?->name }}</p>
                        <h3 class="mt-1 font-semibold text-slate-900">{{ $related->name }}</h3>
                        <p class="mt-2 text-sm font-bold text-slate-800">{{ number_format((float) $related->price, 2) }} €</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
