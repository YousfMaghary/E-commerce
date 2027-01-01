<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Category;
use App\Models\Admin\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $inventoryValue = Product::query()
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as total')
            ->value('total');

        $lowStock = Product::query()->where('quantity', '<=', 10)->count();

        return [
            Stat::make('Products', Product::query()->count())
                ->description('Products in the catalogue')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),
            Stat::make('Categories', Category::query()->count())
                ->description('Product categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),
            Stat::make('Users', User::query()->count())
                ->description('Registered user accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Inventory value', '$' . number_format((float) $inventoryValue, 2))
                ->description('Total value of stock on hand')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
            Stat::make('Low stock', $lowStock)
                ->description('Products with 10 units or less')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStock > 0 ? 'danger' : 'success'),
        ];
    }
}
