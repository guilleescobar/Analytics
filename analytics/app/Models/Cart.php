<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id'])]
class Cart extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function totalAmount(): float
    {
        return (float) $this->items->sum(
            fn (CartItem $item): float => (float) $item->product->price * $item->quantity
        );
    }

    public function totalQuantity(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
