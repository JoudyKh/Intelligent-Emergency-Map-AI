<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Enums\PhoneTypeEnum;
use App\Models\Phone;
use App\Rules\UniquePhoneRule;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Add phone number to form data
        $authPhone = $this->record->authPhone;
        if ($authPhone) {
            $data['phone'] = $authPhone->number;
        }
        
        // Add roles to form data
        $data['roles'] = $this->record->roles->pluck('name')->toArray();
        
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Remove phone from data as it will be handled separately
        $phone = $data['phone'] ?? null;
        unset($data['phone']);
        
        // Remove roles from data as it will be handled separately
        $roles = $data['roles'] ?? [];
        unset($data['roles']);
        
        return $data;
    }

    protected function getValidationRules(): array
    {
        return [
            'phone' => [
                'required',
                'string',
                'phone:SY',
                'min:8',
                'max:15',
                new UniquePhoneRule($this->record->id),
            ],
        ];
    }

    protected function afterSave(): void
    {
        // Update roles
        if (isset($this->data['roles']) && is_array($this->data['roles'])) {
            $this->record->syncRoles($this->data['roles']);
        }
        
        // Update or create phone record
        if (isset($this->data['phone']) && $this->data['phone']) {
            $authPhone = $this->record->authPhone;
            
            if ($authPhone) {
                // Update existing phone
                $authPhone->update([
                    'number' => $this->data['phone'],
                ]);
            } else {
                // Create new phone
                Phone::create([
                    'user_id' => $this->record->id,
                    'number' => $this->data['phone'],
                    'type' => PhoneTypeEnum::AUTH->value,
                    'verified_at' => now(),
                ]);
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
