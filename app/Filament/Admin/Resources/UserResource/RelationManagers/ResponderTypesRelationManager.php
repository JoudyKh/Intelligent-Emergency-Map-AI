<?php

namespace App\Filament\Admin\Resources\UserResource\RelationManagers;

use App\Models\ResponderType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;

class ResponderTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'responderTypes';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament.users_management.user.responder_types.label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.users_management.user.responder_types.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.users_management.user.responder_types.plural_model_label');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('responder_type_id')
                    ->label(__('filament.emergency_management.responder_types.label'))
                    ->options(function () {
                        return ResponderType::with('emergencyType')
                            ->get()
                            ->mapWithKeys(function ($responderType) {
                                $label = $responderType->emergencyType->name . ' - ' . $responderType->name;
                                return [$responderType->id => $label];
                            })
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->helperText('Users can only be assigned to one responder type at a time.'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.users_management.user.responder_types.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label(__('filament.users_management.user.responder_types.description'))
                    ->searchable()
                    ->limit(50),
                TextColumn::make('emergencyType.name')
                    ->label(__('filament.users_management.user.responder_types.emergency_type'))
                    ->badge()
                    ->color('info'),
                TextColumn::make('pivot.created_at')
                    ->label(__('filament.users_management.user.responder_types.assigned_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->label('Assign Responder Type')
                    ->visible(fn () => $this->getOwnerRecord()->responderTypes()->count() === 0)
                    ->attachAnother(false)
                    ->form(fn (Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->label(__('filament.users_management.user.responder_types.label'))
                            ->helperText('Users can only be assigned to one responder type at a time.')
                            ->options(function () {
                                return ResponderType::with('emergencyType')
                                    ->get()
                                    ->mapWithKeys(function ($responderType) {
                                        $label = $responderType->emergencyType->name . ' - ' . $responderType->name;
                                        return [$responderType->id => $label];
                                    })
                                    ->toArray();
                            }),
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
            ->emptyStateHeading(__('filament.users_management.user.responder_types.no_responder_type_assigned'))
            ->emptyStateDescription(__('filament.users_management.user.responder_types.assign_responder_type_to_start'));
    }
}
