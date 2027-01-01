<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                ImageEntry::make('image')->label('Image')->disk('public'),
                TextEntry::make('name')->label('Product name'),
                TextEntry::make('category.name')->label('Category')->badge(),
                TextEntry::make('quantity')->label('Quantity in stock')->numeric(),
                TextEntry::make('price')->label('Price')->money('USD'),
                TextEntry::make('description')
                    ->label('Description')
                    ->placeholder('No description')
                    ->columnSpanFull(),
                TextEntry::make('created_at')->label('Created at')->dateTime(),
                TextEntry::make('updated_at')->label('Updated at')->dateTime(),
            ]);
    }
}
