<?php

namespace App\Filament\Admin\Resources\CivilEmergencyResource\Pages;

use App\Filament\Admin\Resources\CivilEmergencyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCivilEmergencies extends ListRecords
{
    protected static string $resource = CivilEmergencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action - admins cannot create civil emergencies
        ];
    }
}
