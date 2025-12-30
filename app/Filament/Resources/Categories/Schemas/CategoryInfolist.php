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
                TextEntry::make('name'),
                TextEntry::make('type')
                    ->badge()
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'project' => 'Project',
                            'task' => 'Task',
                            default => ucfirst($state),
                        };
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'project'    => 'success',
                        'task' => 'primary',
                        default     => 'primary',
                    }),
                TextEntry::make('description')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}