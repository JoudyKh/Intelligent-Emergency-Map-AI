<?php

namespace App\Filament\Admin\Resources\EmergencyTypeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

class ResponderTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'responderTypes';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament.emergency_management.emergency_type.responder_types');
    }

    public static function getModelLabel(): string
    {
        return __('filament.emergency_management.responder_types.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.emergency_management.responder_types.plural_model_label');
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Admin\Resources\EmergencyTypeResource\RelationManagers\UsersRelationManager::class,
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('filament.emergency_management.responder_types.name'))
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label(__('filament.emergency_management.responder_types.description'))
                    ->maxLength(500)
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.emergency_management.responder_types.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label(__('filament.emergency_management.responder_types.description'))
                    ->searchable()
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
