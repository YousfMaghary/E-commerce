<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Category;
use Filament\Widgets\ChartWidget;

class ProductsByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Products by category';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => $categories->pluck('products_count')->all(),
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => $categories->pluck('name')->all(),
        ];
    }
}
