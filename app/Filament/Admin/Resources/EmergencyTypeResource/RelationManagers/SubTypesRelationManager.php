<?php

namespace App\Filament\Admin\Resources\EmergencyTypeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ColorPicker;
use Illuminate\Database\Eloquent\Model;

class SubTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'subTypes';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament.emergency_management.emergency_type.sub_types');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('filament.emergency_management.emergency_type.name'))
                    ->required()
                    ->maxLength(255)
                    ->disabled(), // Name field is read-only for sub-types
                Textarea::make('description')
                    ->label(__('filament.emergency_management.emergency_type.description'))
                    ->maxLength(500)
                    ->rows(3),
                ColorPicker::make('color')
                    ->label(__('filament.emergency_management.emergency_type.color'))
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.emergency_management.emergency_type.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label(__('filament.emergency_management.emergency_type.description'))
                    ->searchable()
                    ->limit(50),
                ColorColumn::make('color')
                    ->label(__('filament.emergency_management.emergency_type.color'))
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // No create action - sub-types cannot be created by admin
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // No delete action - sub-types cannot be deleted by admin
            ])
            ->bulkActions([
                // No bulk actions - sub-types cannot be deleted by admin
            ]);
    }
}
