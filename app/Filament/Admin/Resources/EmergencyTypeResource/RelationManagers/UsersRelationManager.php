<?php

namespace App\Filament\Admin\Resources\EmergencyTypeResource\RelationManagers;

use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'users';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament.emergency_management.responder_types.assigned_users');
    }

    public static function getModelLabel(): string
    {
        return __('filament.emergency_management.responder_types.user_name');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.emergency_management.responder_types.assigned_users');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('users')
                    ->label(__('filament.emergency_management.responder_types.assign_users'))
                    ->multiple()
                    ->options(function () {
                        return User::all()->pluck('name', 'id')->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->helperText(__('filament.emergency_management.responder_types.role_hint') . ' Note: Users can only be assigned to one responder type at a time.'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.emergency_management.responder_types.user_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label(__('filament.emergency_management.responder_types.user_role'))
                    ->badge()
                    ->color(fn (string $state): string => 
                        $state === RoleEnum::RESPONDER->value ? 'success' : 'warning'
                    )
                    ->getStateUsing(function (User $record) {
                        return $record->roles->pluck('name')->toArray();
                    }),
                TextColumn::make('pivot.created_at')
                    ->label(__('filament.emergency_management.responder_types.assigned_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->label(__('filament.emergency_management.responder_types.assign_users'))
                    ->form(fn (Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->label(__('filament.emergency_management.responder_types.user_name'))
                            ->helperText(__('filament.emergency_management.responder_types.role_hint')),
                    ]),
            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('filament.emergency_management.responder_types.no_users_assigned'))
            ->emptyStateDescription(__('filament.emergency_management.responder_types.add_users_to_start'));
    }
}
