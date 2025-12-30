<?php

namespace App\Filament\Resources\Servers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('provider')
                    ->required(),
                    
                TextInput::make('name')
                    ->required(),
                TextInput::make('ssh_user')
                    ->default(null),
                TextInput::make('ip')
                    ->default(null),    
                TextInput::make('local_ip')
                    ->default(null),
                TextInput::make('provider_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('port')
                    ->required()
                    ->numeric()
                    ->default(22),
                TextInput::make('os')
                    ->required(),
                
                Textarea::make('provider_data')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('authentication')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('public_key')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('installing'),
                TextInput::make('progress')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('progress_step')
                    ->default(null),
                Textarea::make('feature_data')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('updates')
                    ->required()
                    ->numeric()
                    ->default(0),
                DateTimePicker::make('last_update_check'),
            ]);
    }
}