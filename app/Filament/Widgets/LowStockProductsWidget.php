<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProductsWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Low stock products')
            ->query(
                Product::query()
                    ->with('category')
                    ->where('quantity', '<=', 10)
                    ->orderBy('quantity')
            )
            ->columns([
                TextColumn::make('name')->label('Product')->searchable(),
                TextColumn::make('category.name')->label('Category')->badge(),
                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->badge()
                    ->color(fn ($state): string => $state <= 5 ? 'danger' : 'warning'),
                TextColumn::make('price')->label('Price')->money('USD'),
            ])
            ->paginated([5, 10]);
    }
}
