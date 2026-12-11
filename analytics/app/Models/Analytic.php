<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['key', 'user_id', 'product_id', 'order_id', 'session_id', 'metadata'])]
class Analytic extends Model
{
    public const string KEY_CATALOG_SEARCH = 'catalog_search';

    public const string KEY_PRODUCT_VIEWED = 'product_viewed';

    public const string KEY_PRODUCT_ADDED_TO_CART = 'product_added_to_cart';

    public const string KEY_CART_QUANTITY_UPDATED = 'cart_quantity_updated';

    public const string KEY_PRODUCT_REMOVED_FROM_CART = 'product_removed_from_cart';

    public const string KEY_CHECKOUT_STARTED = 'checkout_started';

    public const string KEY_ORDER_COMPLETED = 'order_completed';

    public const string KEY_PRODUCT_PURCHASED = 'product_purchased';

    public const string KEY_USER_REGISTERED = 'user_registered';

    public const string KEY_USER_LOGGED_IN = 'user_logged_in';

    public const string KEY_USER_UPDATED = 'user_updated';

    public const string KEY_USER_DELETED = 'user_deleted';

    public const string KEY_ERROR_OCCURRED = 'error_occurred';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
