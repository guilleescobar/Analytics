<?php

namespace App\Services;

use App\Models\Analytic;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AnalyticsService
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function track(
        string $key,
        ?int $productId = null,
        ?int $orderId = null,
        array $metadata = [],
        ?int $userId = null,
    ): void {
        try {
            $sessionId = request()->hasSession() ? request()->session()->getId() : null;

            Analytic::query()->create([
                'key' => $key,
                'user_id' => $userId ?? Auth::id(),
                'product_id' => $productId,
                'order_id' => $orderId,
                'session_id' => $sessionId,
                'metadata' => $metadata === [] ? null : $metadata,
            ]);
        } catch (Throwable) {
            // Analytics tracking must never interrupt user flows.
        }
    }
}
