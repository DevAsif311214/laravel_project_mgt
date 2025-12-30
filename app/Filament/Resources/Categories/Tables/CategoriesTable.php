<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        $limit=50;
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('type')
                    ->badge()
                    ->sortable()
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
                TextColumn::make('description')
                    ->limit($limit)
                    ->tooltip(fn (TextColumn $column): ?string =>
                        strlen($column->getState()) > $limit
                            ? $column->getState()
                            : null
                    )
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('created_at')
                    ->date()
                    ->label('Created')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->date()
                    ->label('Updated')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}