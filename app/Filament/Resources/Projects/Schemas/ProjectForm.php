<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                DateTimePicker::make('start_date'),
                DateTimePicker::make('end_date'),
                FileUpload::make('image_path')
                    ->image(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'on_hold' => 'On hold',
                        'in_progress' => 'In progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
                Select::make('created_by')
                    ->relationship('creator', 'name')
                    ->hidden()
                    ->default(fn (): ?int => Auth::id())
                    ->required(),
                Select::make('updated_by')
                    ->relationship('updater', 'name')
                    ->hidden()
                    ->default(fn (): ?int => Auth::id())
                    ->required(),
                Select::make('client_id')
                    ->relationship('client', 'name')
                    ->searchable() 
                    ->preload()
                    ->required(),
                Select::make('category_id')
                    ->relationship(
                        'category',
                        'name',
                        fn (Builder $query) => $query->where('type', 'project'),
                    )
                    ->searchable()
                    ->default(fn (): ?int => Category::where('type', 'project')->value('id'))
                    ->helperText(fn (): string => 'Default category: ' .
                        (Category::where('type', 'project')->value('name') ?? 'none'))
                    ->preload()
                    ->required(),
                  
            ]);
    }
}
