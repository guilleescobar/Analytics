<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function index(Request $request): View
    {
        $cart = Cart::query()
            ->with(['items.product.category'])
            ->firstOrCreate(['user_id' => $request->user()->id]);

        return view('cart.index', [
            'cart' => $cart,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $product = Product::query()->findOrFail($validated['product_id']);

        if (! $product->is_active || $product->stock < $quantity) {
            return back()->with('error', 'No hay stock suficiente para este producto.');
        }

        $cart = Cart::query()->firstOrCreate(['user_id' => $request->user()->id]);

        $item = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + $quantity;
        if ($newQuantity > $product->stock) {
            return back()->with('error', 'La cantidad supera el stock disponible ('.$product->stock.' uds).');
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            CartItem::query()->create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        $this->analytics->track(
            key: Analytic::KEY_PRODUCT_ADDED_TO_CART,
            productId: $product->id,
            metadata: [
                'quantity' => $quantity,
                'cart_quantity' => $newQuantity,
                'price' => (float) $product->price,
            ],
        );

        return redirect()->route('cart.index')->with('success', 'Producto añadido al carrito.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) $validated['quantity'];
        if ($quantity > $cartItem->product->stock) {
            return back()->with('error', 'Solo hay '.$cartItem->product->stock.' unidades disponibles.');
        }

        $cartItem->update(['quantity' => $quantity]);

        $this->analytics->track(
            key: Analytic::KEY_CART_QUANTITY_UPDATED,
            productId: $cartItem->product_id,
            metadata: ['quantity' => $quantity],
        );

        return redirect()->route('cart.index')->with('success', 'Cantidad actualizada.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $productId = $cartItem->product_id;
        $cartItem->delete();

        $this->analytics->track(
            key: Analytic::KEY_PRODUCT_REMOVED_FROM_CART,
            productId: $productId,
        );

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }
}
