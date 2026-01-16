<?php

namespace App\Filament\Admin\Resources\EmergencyTypeResource\Pages;

use App\Filament\Admin\Resources\EmergencyTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEmergencyType extends EditRecord
{
    protected static string $resource = EmergencyTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No delete action - emergency types cannot be deleted
        ];
    }
}
