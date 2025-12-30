<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('phone')
                    ->placeholder('-'),
                TextEntry::make('address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->badge()
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'active' => 'Active',
                            'in_active' => 'In Active',
                            default => ucfirst($state),
                        };
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active'    => 'success',
                        'in_active' => 'warning',
                        default     => 'secondary',
                    }),         

                TextEntry::make('creator.name')
                ->label('Creator'),
                TextEntry::make('updater.name')
                ->label('Updater'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}