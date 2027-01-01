<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Name'),
                TextEntry::make('email')->label('Email address'),
                IconEntry::make('is_admin')->label('Administrator')->boolean(),
                TextEntry::make('created_at')->label('Created at')->dateTime(),
                TextEntry::make('updated_at')->label('Updated at')->dateTime(),
            ]);
    }
}
