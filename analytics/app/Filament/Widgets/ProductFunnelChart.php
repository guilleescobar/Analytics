<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class ProductFunnelChart extends ChartWidget
{
    protected ?string $heading = 'Embudo de conversión de productos';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $steps = [
            'Búsquedas' => Analytic::KEY_CATALOG_SEARCH,
            'Vistas producto' => Analytic::KEY_PRODUCT_VIEWED,
            'Añadido a carrito' => Analytic::KEY_PRODUCT_ADDED_TO_CART,
            'Inicio checkout' => Analytic::KEY_CHECKOUT_STARTED,
            'Producto comprado' => Analytic::KEY_PRODUCT_PURCHASED,
        ];

        $counts = [];
        foreach ($steps as $key) {
            $counts[] = Analytic::query()->where('key', $key)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => $counts,
                    'backgroundColor' => [
                        '#6366f1',
                        '#3b82f6',
                        '#0ea5e9',
                        '#f59e0b',
                        '#10b981',
                    ],
                ],
            ],
            'labels' => array_keys($steps),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
