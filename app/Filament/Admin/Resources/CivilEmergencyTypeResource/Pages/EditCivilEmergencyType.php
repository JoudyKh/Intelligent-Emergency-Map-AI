<?php

namespace App\Filament\Admin\Resources\CivilEmergencyTypeResource\Pages;

use App\Filament\Admin\Resources\CivilEmergencyTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCivilEmergencyType extends EditRecord
{
    protected static string $resource = CivilEmergencyTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
