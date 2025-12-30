<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Models\Category;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null),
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
                Select::make('priority')
                    ->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'])
                    ->default('medium')
                    ->required(),
                DatePicker::make('due_date'),
                Select::make('assigned_user_id')
                    ->relationship('assignedUser', 'name')
                    ->default(null),
                Select::make('project_id')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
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
                Select::make('category_id')
                    ->relationship(
                        'category',
                        'name',
                        fn (Builder $query) => $query->where('type', 'task'),
                    )
                    ->searchable()
                    ->default(fn (): ?int => Category::where('type', 'task')->value('id'))
                    ->helperText(fn (): string => 'Default category: ' .
                        (Category::where('type', 'task')->value('name') ?? 'none'))
                    ->preload()
                    ->required(),
            ]);
    }
}