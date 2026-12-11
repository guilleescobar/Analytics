@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' - Tienda Analytics')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-medium text-indigo-600 hover:underline">&larr; Volver a mis pedidos</a>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Pedido {{ $order->order_number }}</h1>
        </div>

        <span class="rounded-full bg-indigo-50 px-4 py-1.5 text-sm font-semibold text-indigo-700">
            Estado de envío: {{ $order->status->getLabel() }}
        </span>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900">Productos comprados</h2>
        <div class="divide-y divide-slate-100">
            @foreach ($order->items as $item)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                        <p class="text-xs text-slate-500">{{ $item->quantity }} x {{ number_format((float) $item->unit_price, 2) }} €</p>
                    </div>
                    <span class="font-bold text-slate-900">{{ number_format((float) $item->subtotal, 2) }} €</span>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between border-t border-slate-200 pt-4 text-lg font-bold text-slate-900">
            <span>Total pagado</span>
            <span>{{ number_format((float) $order->total, 2) }} €</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-700 space-y-1">
        <h2 class="text-base font-bold text-slate-900 mb-2">Dirección de envío</h2>
        <p>{{ $order->shipping_address }}</p>
        <p>{{ $order->shipping_postal_code }}, {{ $order->shipping_city }}</p>
        @if ($order->notes)
            <p class="pt-2 text-xs text-slate-500">Notas: {{ $order->notes }}</p>
        @endif
    </div>
</div>
@endsection
