@extends('layouts.app')

@section('title', 'Finalizar compra - Tienda Analytics')

@section('content')
<div class="grid gap-8 lg:grid-cols-3">
    <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Datos de envío</h1>
        <p class="mt-1 text-sm text-slate-600">Introduce la dirección donde quieres recibir tu pedido.</p>

        <form method="POST" action="{{ route('orders.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="shipping_address" class="block text-sm font-medium text-slate-700">Dirección</label>
                <input id="shipping_address" name="shipping_address" type="text" value="{{ old('shipping_address') }}" required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="shipping_city" class="block text-sm font-medium text-slate-700">Ciudad</label>
                    <input id="shipping_city" name="shipping_city" type="text" value="{{ old('shipping_city') }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label for="shipping_postal_code" class="block text-sm font-medium text-slate-700">Código postal</label>
                    <input id="shipping_postal_code" name="shipping_postal_code" type="text" value="{{ old('shipping_postal_code') }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700">Notas de entrega (opcional)</label>
                <textarea id="notes" name="notes" rows="3"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                Confirmar y pagar {{ number_format($cart->totalAmount(), 2) }} €
            </button>
        </form>
    </div>

    <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Tu pedido</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            @foreach ($cart->items as $item)
                <li class="py-3 flex justify-between gap-2">
                    <span class="text-slate-700">{{ $item->quantity }}x {{ $item->product->name }}</span>
                    <span class="font-semibold text-slate-900">{{ number_format($item->subtotal(), 2) }} €</span>
                </li>
            @endforeach
        </ul>
        <div class="flex justify-between border-t border-slate-200 pt-4 text-lg font-bold text-slate-900">
            <span>Total</span>
            <span>{{ number_format($cart->totalAmount(), 2) }} €</span>
        </div>
    </aside>
</div>
@endsection
