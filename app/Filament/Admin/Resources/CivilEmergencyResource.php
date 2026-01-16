<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CivilEmergencyResource\Pages;
use App\Filament\Admin\Resources\CivilEmergencyResource\RelationManagers;
use App\Models\CivilEmergency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class CivilEmergencyResource extends Resource
{
    protected static ?string $model = CivilEmergency::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    public static function getNavigationGroup(): string
    {
        return __('filament.civil_emergency_management.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.civil_emergency_management.civil_emergency.plural_label');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->label(__('filament.civil_emergency_management.civil_emergency.id'))
                    ->disabled()
                    ->dehydrated(false),
                Forms\Components\TextInput::make('title')
                    ->label(__('filament.civil_emergency_management.civil_emergency.title'))
                    ->required()
                    ->maxLength(255)
                    ->disabled(),
                Forms\Components\Textarea::make('description')
                    ->label(__('filament.civil_emergency_management.civil_emergency.description'))
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->disabled(),
                Forms\Components\Select::make('city_id')
                    ->label(__('filament.civil_emergency_management.civil_emergency.city'))
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(),
                Forms\Components\Select::make('civil_emergency_type_id')
                    ->label(__('filament.civil_emergency_management.civil_emergency.type'))
                    ->relationship('civilEmergencyType', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(),
                Forms\Components\TextInput::make('priority')
                    ->label(__('filament.civil_emergency_management.civil_emergency.priority'))
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->required()
                    ->helperText(__('filament.civil_emergency_management.civil_emergency.priority_helper')),
                SpatieMediaLibraryFileUpload::make('images')
                    ->label(__('filament.civil_emergency_management.civil_emergency.images'))
                    ->collection('images')
                    ->multiple()
                    ->image()
                    ->imageEditor()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
                    ->maxSize(4096)
                    ->disabled(),
                Forms\Components\DateTimePicker::make('created_at')
                    ->label(__('filament.civil_emergency_management.civil_emergency.created_at'))
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('filament.civil_emergency_management.civil_emergency.title'))
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('city.name')
                    ->label(__('filament.civil_emergency_management.civil_emergency.city'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('civilEmergencyType.name')
                    ->label(__('filament.civil_emergency_management.civil_emergency.type'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('priority')
                    ->label(__('filament.civil_emergency_management.civil_emergency.priority'))
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'gray',
                        2 => 'info',
                        3 => 'warning',
                        4 => 'danger',
                        5 => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.civil_emergency_management.civil_emergency.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('filament.civil_emergency_management.civil_emergency.status'))
                    ->options([
                        'pending' => __('filament.civil_emergency_management.civil_emergency.statuses.pending'),
                        'in_progress' => __('filament.civil_emergency_management.civil_emergency.statuses.in_progress'),
                        'resolved' => __('filament.civil_emergency_management.civil_emergency.statuses.resolved'),
                        'closed' => __('filament.civil_emergency_management.civil_emergency.statuses.closed'),
                    ]),
                Tables\Filters\SelectFilter::make('city')
                    ->label(__('filament.civil_emergency_management.civil_emergency.city'))
                    ->relationship('city', 'name'),
                Tables\Filters\SelectFilter::make('type')
                    ->label(__('filament.civil_emergency_management.civil_emergency.type'))
                    ->relationship('civilEmergencyType', 'name'),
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
            'index' => Pages\ListCivilEmergencies::route('/'),
            'edit' => Pages\EditCivilEmergency::route('/{record}/edit'),
        ];
    }
}
