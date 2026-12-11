<?php

namespace App\Services;

use App\Models\Analytic;
use App\Models\Exception as ExceptionRecord;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ExceptionLogger
{
    public function log(Throwable $e): void
    {
        try {
            $request = request();

            ExceptionRecord::query()->create([
                'user_id' => Auth::id(),
                'exception_class' => $e::class,
                'message' => $e->getMessage() ?: $e::class,
                'code' => (string) $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => mb_substr($e->getTraceAsString(), 0, 10000),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'context' => [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            app(AnalyticsService::class)->track(
                key: Analytic::KEY_ERROR_OCCURRED,
                metadata: [
                    'exception_class' => $e::class,
                    'message' => mb_substr($e->getMessage(), 0, 200),
                ],
            );
        } catch (Throwable) {
            // Prevent recursive exception loops when database is unavailable.
        }
    }
}
