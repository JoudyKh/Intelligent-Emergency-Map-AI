<?php

namespace App\Filament\Admin\Resources\CivilEmergencyResource\Pages;

use App\Filament\Admin\Resources\CivilEmergencyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCivilEmergency extends EditRecord
{
    protected static string $resource = CivilEmergencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
