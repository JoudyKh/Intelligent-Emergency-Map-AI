<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Enums\RoleEnum;
use App\Enums\PhoneTypeEnum;
use App\Models\Phone;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Remove phone from data as it will be handled separately
        $phone = $data['phone'] ?? null;
        unset($data['phone']);
        
        // Hash the password if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Assign selected roles
        if (isset($this->data['roles']) && is_array($this->data['roles'])) {
            $this->record->syncRoles($this->data['roles']);
        }
        
        // Create phone record if phone number was provided
        if (isset($this->data['phone']) && $this->data['phone']) {
            Phone::create([
                'user_id' => $this->record->id,
                'number' => $this->data['phone'],
                'type' => PhoneTypeEnum::AUTH->value,
                'verified_at' => now(),
            ]);
        }
    }
}
