<?php

namespace App\Filament\Admin\Resources\CivilEmergencyTypeResource\Pages;

use App\Filament\Admin\Resources\CivilEmergencyTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCivilEmergencyTypes extends ListRecords
{
    protected static string $resource = CivilEmergencyTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
