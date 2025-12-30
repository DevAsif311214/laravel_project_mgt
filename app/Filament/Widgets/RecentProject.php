<?php

namespace App\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use App\Models\Project;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentProject extends TableWidget
{
    use HasWidgetShield;
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;
    
    public function table(Table $table): Table
    {
        $limit=10;
        return $table
            ->query(fn (): Builder => Project::query())
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->limit($limit)
                    ->tooltip(fn (TextColumn $column): ?string =>
                        strlen($column->getState()) > $limit
                            ? $column->getState()
                            : null
                    ),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                ImageColumn::make('image_path')
                ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('status')
                ->badge()
                ->sortable()
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'pending' => 'Pending',
                    'on_hold' => 'On hold',
                    'in_progress' => 'In progress',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                    default => ucfirst($state),
                })
                ->icon(fn (string $state): string => match ($state) {
                    'pending' => 'heroicon-o-clock',
                    'on_hold' => 'heroicon-o-pause',
                    'in_progress' => 'heroicon-o-arrow-path',
                    'completed' => 'heroicon-o-check-circle',
                    'cancelled' => 'heroicon-o-x-circle',
                    default => 'heroicon-o-question-mark-circle',
                })
                ->iconPosition('before') // this is default, but explicit
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'primary',
                    'on_hold' => 'secondary',
                    'in_progress' => 'info',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'primary',
                }),

                TextColumn::make('client.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('category.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('created_at', 'desc')
            
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
