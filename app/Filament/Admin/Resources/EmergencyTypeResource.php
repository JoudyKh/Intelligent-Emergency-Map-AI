<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\EmergencyTypeResource\Pages;
use App\Filament\Admin\Resources\EmergencyTypeResource\RelationManagers;
use App\Models\EmergencyType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Tables\Columns\ColorColumn;

class EmergencyTypeResource extends Resource
{
    protected static ?string $model = EmergencyType::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    public static function getNavigationGroup(): string
    {
        return __('filament.emergency_management.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.emergency_management.emergency_type.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.emergency_management.emergency_type.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.emergency_management.emergency_type.plural_label');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('filament.emergency_management.emergency_type.name'))
                    ->maxLength(255)
                    ->required()
                    ->disabled(), // Name field is read-only for main types
                TextInput::make('description')
                    ->label(__('filament.emergency_management.emergency_type.description'))
                    ->maxLength(500),
                ColorPicker::make('color')
                    ->label(__('filament.emergency_management.emergency_type.color')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.emergency_management.emergency_type.name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('description')
                    ->label(__('filament.emergency_management.emergency_type.description'))
                    ->searchable()
                    ->toggleable()
                    ->limit(50),
                TextColumn::make('subTypesCount')
                    ->label(__('filament.emergency_management.emergency_type.sub_types_count'))
                    ->counts('subTypes')
                    ->toggleable(),
                ColorColumn::make('color')
                    ->label(__('filament.emergency_management.emergency_type.color'))
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label(__('filament.emergency_management.emergency_type.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for main types
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->mainTypes()->with('subTypes'));
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SubTypesRelationManager::class,
            RelationManagers\ResponderTypesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmergencyTypes::route('/'),
            'edit' => Pages\EditEmergencyType::route('/{record}/edit'),
        ];
    }
}
