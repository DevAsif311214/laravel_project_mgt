<?php

namespace App\Filament\Resources\Providers\Pages;

use App\Filament\Resources\Providers\ProviderResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ListRecords;

class ListProviders extends ListRecords
{
    protected static string $resource = ProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modalHeading('Create Provider')
                ->modalSubmitActionLabel('Save')
                ->modalWidth('lg'),
        ];
    }

    public function getDefaultActionUrl(Action $action): ?string
    {
        if ($action instanceof EditAction || $action instanceof CreateAction) {
            return null;
        }

        return parent::getDefaultActionUrl($action);
    }
}
