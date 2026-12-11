<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items.product');

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $cart = Cart::query()
            ->with('items.product')
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($cart->items as $item) {
            $this->analytics->track(
                key: Analytic::KEY_CHECKOUT_STARTED,
                productId: $item->product_id,
                metadata: [
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->product->price,
                ],
            );
        }

        return view('orders.create', [
            'cart' => $cart,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = Cart::query()
            ->with('items.product')
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($cart->items as $item) {
            if (! $item->product->is_active || $item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')->with(
                    'error',
                    "Stock insuficiente para {$item->product->name}."
                );
            }
        }

        $order = DB::transaction(function () use ($request, $validated, $cart): Order {
            $total = $cart->totalAmount();

            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'order_number' => 'ORD-'.strtoupper(Str::random(8)),
                'status' => OrderStatus::Pending,
                'total' => $total,
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $subtotal = (float) $item->product->price * $item->quantity;

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'unit_price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order;
        });

        $this->analytics->track(
            key: Analytic::KEY_ORDER_COMPLETED,
            orderId: $order->id,
            metadata: [
                'order_number' => $order->order_number,
                'total' => (float) $order->total,
                'items_count' => $order->items()->count(),
            ],
        );

        foreach ($order->items as $orderItem) {
            $this->analytics->track(
                key: Analytic::KEY_PRODUCT_PURCHASED,
                productId: $orderItem->product_id,
                orderId: $order->id,
                metadata: [
                    'quantity' => $orderItem->quantity,
                    'unit_price' => (float) $orderItem->unit_price,
                    'subtotal' => (float) $orderItem->subtotal,
                ],
            );
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pedido realizado con éxito.');
    }
}
