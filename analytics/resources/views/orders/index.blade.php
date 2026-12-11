@extends('layouts.app')

@section('title', 'Mis pedidos - Tienda Analytics')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">Historial de pedidos</h1>

    @if ($orders->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="text-base font-medium text-slate-700">Todavía no has realizado ningún pedido.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                Ir a la tienda
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-slate-900">{{ $order->order_number }}</span>
                            <span class="rounded-full bg-indigo-50 px-3 py-0.5 text-xs font-semibold text-indigo-700">
                                {{ $order->status->getLabel() }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items->count() }} producto(s) · {{ $order->shipping_city }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-lg font-bold text-slate-900">{{ number_format((float) $order->total, 2) }} €</span>
                        <a href="{{ route('orders.show', $order) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Ver detalle
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
