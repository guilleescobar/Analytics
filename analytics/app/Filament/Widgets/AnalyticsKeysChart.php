<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class AnalyticsKeysChart extends ChartWidget
{
    protected ?string $heading = 'Eventos registrados por key';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $rows = Analytic::query()
            ->selectRaw('`key`, COUNT(*) as total')
            ->groupBy('key')
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total eventos',
                    'data' => $rows->pluck('total')->all(),
                    'backgroundColor' => '#6366f1',
                ],
            ],
            'labels' => $rows->pluck('key')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
