@extends('layouts.app')

@section('title', 'Carrito de compra - Tienda Analytics')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">Tu carrito de compra</h1>

    @if ($cart->items->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="text-base font-medium text-slate-700">Tu carrito está vacío.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                Explorar productos
            </a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-4">
                @foreach ($cart->items as $item)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div>
                            <p class="text-xs font-medium text-indigo-600">{{ $item->product->category?->name }}</p>
                            <a href="{{ route('products.show', $item->product) }}" class="text-base font-semibold text-slate-900 hover:text-indigo-600">
                                {{ $item->product->name }}
                            </a>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ number_format((float) $item->product->price, 2) }} € / unidad
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $item->product->stock }}" value="{{ $item->quantity }}"
                                    class="w-16 rounded-lg border border-slate-300 px-2 py-1.5 text-sm text-center">
                                <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                                    Actualizar
                                </button>
                            </form>

                            <span class="min-w-[80px] text-right font-bold text-slate-900">
                                {{ number_format($item->subtotal(), 2) }} €
                            </span>

                            <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    Quitar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Resumen</h2>
                <div class="flex justify-between text-sm text-slate-600">
                    <span>Artículos</span>
                    <span>{{ $cart->totalQuantity() }}</span>
                </div>
                <div class="flex justify-between border-t border-slate-100 pt-4 text-lg font-bold text-slate-900">
                    <span>Total</span>
                    <span>{{ number_format($cart->totalAmount(), 2) }} €</span>
                </div>

                <a href="{{ route('checkout.create') }}" class="block w-full rounded-lg bg-indigo-600 px-5 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-500 transition">
                    Tramitar pedido
                </a>
            </aside>
        </div>
    @endif
</div>
@endsection
