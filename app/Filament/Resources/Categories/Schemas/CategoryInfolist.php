<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Category name'),
                TextEntry::make('products_count')
                    ->label('Products')
                    ->state(fn ($record): int => $record->products()->count()),
                TextEntry::make('created_at')->label('Created at')->dateTime(),
                TextEntry::make('updated_at')->label('Updated at')->dateTime(),
            ]);
    }
}
