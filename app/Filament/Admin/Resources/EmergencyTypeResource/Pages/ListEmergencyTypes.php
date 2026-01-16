<?php

namespace App\Filament\Admin\Resources\EmergencyTypeResource\Pages;

use App\Filament\Admin\Resources\EmergencyTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEmergencyTypes extends ListRecords
{
    protected static string $resource = EmergencyTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action - emergency types cannot be created
        ];
    }
}
