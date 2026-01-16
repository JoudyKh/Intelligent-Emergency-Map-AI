<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CivilEmergencyTypeResource\Pages;
use App\Filament\Admin\Resources\CivilEmergencyTypeResource\RelationManagers;
use App\Models\CivilEmergencyType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CivilEmergencyTypeResource extends Resource
{
    protected static ?string $model = CivilEmergencyType::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    public static function getNavigationGroup(): string
    {
        return __('filament.civil_emergency_management.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency_type.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency_type.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency_type.plural_label');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.name'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('description')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.description'))
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.name'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.description'))
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('civilEmergencies_count')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.civil_emergencies_count'))
                    ->counts('civilEmergencies')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.civil_emergency_management.civil_emergency_type.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCivilEmergencyTypes::route('/'),
            'create' => Pages\CreateCivilEmergencyType::route('/create'),
            'edit' => Pages\EditCivilEmergencyType::route('/{record}/edit'),
        ];
    }
}
