<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $views = Analytic::query()->where('key', Analytic::KEY_PRODUCT_VIEWED)->count();
        $addedToCart = Analytic::query()->where('key', Analytic::KEY_PRODUCT_ADDED_TO_CART)->count();
        $purchased = Analytic::query()->where('key', Analytic::KEY_PRODUCT_PURCHASED)->count();

        $conversionRate = $views > 0 ? round(($purchased / $views) * 100, 1) : 0.0;
        $totalRevenue = (float) Order::query()->sum('total');
        $ordersCount = Order::query()->count();
        $unresolvedExceptions = ExceptionRecord::query()->whereNull('resolved_at')->count();
        $usersCount = User::query()->count();

        return [
            Stat::make('Vistas de producto', (string) $views)
                ->description("{$addedToCart} añadidos al carrito")
                ->color('info'),
            Stat::make('Compras / Conversión', "{$purchased} ({$conversionRate}%)")
                ->description("{$ordersCount} pedidos totales")
                ->color('success'),
            Stat::make('Ingresos totales', number_format($totalRevenue, 2).' €')
                ->description("{$usersCount} usuarios registrados")
                ->color('primary'),
            Stat::make('Errores sin resolver', (string) $unresolvedExceptions)
                ->description('Registrados en modelo Exception')
                ->color($unresolvedExceptions > 0 ? 'danger' : 'success'),
        ];
    }
}
