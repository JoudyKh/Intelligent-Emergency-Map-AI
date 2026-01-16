<?php

namespace App\Filament\Admin\Resources;

use App\Enums\PhoneTypeEnum;
use App\Enums\RoleEnum;
use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use App\Rules\PhoneNumberRule;
use App\Rules\UniquePhoneRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Filters\SelectFilter;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getNavigationGroup(): string
    {
        return __('filament.users_management.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.users_management.user.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.users_management.user.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.users_management.user.plural_label');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('filament.users_management.user.name'))
                    ->maxLength(255)
                    ->required(),
                TextInput::make('phone')
                    ->label(__('filament.users_management.user.phone'))
                    ->tel()
                    ->string()
                    ->required()
                    ->rules(function (callable $get, $record) {
                        return [
                            'string',
                            'phone:SY',
                            'min:8',
                            'max:15',
                            new UniquePhoneRule($record?->id),
                        ];
                    })
                    ->validationMessages([
                        'phone' => __('validation.phone.SY'),
                        'required' => __('validation.required', ['attribute' => __('filament.users_management.user.phone')]),
                        'string' => __('validation.string', ['attribute' => __('filament.users_management.user.phone')]),
                        'min' => __('validation.min.string', ['attribute' => __('filament.users_management.user.phone'), 'min' => 8]),
                        'max' => __('validation.max.string', ['attribute' => __('filament.users_management.user.phone'), 'max' => 15]),
                        'unique' => __('validation.unique', ['attribute' => __('filament.users_management.user.phone')]),
                    ]),
                Select::make('roles')
                    ->label(__('filament.users_management.user.roles'))
                    ->multiple()
                    ->minItems(1)
                    ->options([
                        RoleEnum::CITIZEN->value => __('filament.users_management.roles.citizen'),
                        RoleEnum::RESPONDER->value => __('filament.users_management.roles.responder'),
                        RoleEnum::COORDINATOR->value => __('filament.users_management.roles.coordinator'),
                    ])
                    ->searchable(),
                SpatieMediaLibraryFileUpload::make('profile_image')
                    ->label(__('filament.users_management.user.profile_image'))
                    ->collection('profile_image')
                    ->circleCropper()
                    ->image()
                    ->imageEditor()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
                    ->maxSize(4096),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.users_management.user.name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                ImageColumn::make('profile_image')
                    ->label(__('filament.users_management.user.profile_image'))
                    ->circular()
                    ->toggleable()
                    ->getStateUsing(function (User $record) {
                        $mediaUrl = $record->getFirstMediaUrl('profile_image', 'thumb');
                        return $mediaUrl ?: asset('images/default-avatar.svg');
                    }),
                TextColumn::make('authPhone.number')
                    ->label(__('filament.users_management.user.auth_phone'))
                    ->searchable()
                    ->toggleable()
                    ->getStateUsing(function (User $record) {
                        return $record->authPhone?->number;
                    }),
                TextColumn::make('roles')
                    ->label(__('filament.users_management.user.roles'))
                    ->badge()
                    ->color('primary')
                    ->getStateUsing(function (User $record) {
                        return $record->roles->pluck('name')->toArray();
                    }),
                TextColumn::make('last_login_at')
                    ->label(__('filament.users_management.user.last_login_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('last_active_at')
                    ->label(__('filament.users_management.user.last_active_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('created_at')
                    ->label(__('filament.users_management.user.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label(__('filament.users_management.user.roles'))
                    ->multiple()
                    ->options([
                        RoleEnum::CITIZEN->value => __('filament.users_management.roles.citizen'),
                        RoleEnum::RESPONDER->value => __('filament.users_management.roles.responder'),
                        RoleEnum::COORDINATOR->value => __('filament.users_management.roles.coordinator'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (!empty($data['values'])) {
                            foreach ($data['values'] as $role) {
                                $query->whereHas('roles', function (Builder $query) use ($role) {
                                    $query->where('name', $role);
                                });
                            }
                            return $query;
                        }
                        return $query;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['authPhone', 'media', 'roles'])
                ->whereHas('roles', function (Builder $query) {
                    $query->whereIn('name', [
                        RoleEnum::CITIZEN->value,
                        RoleEnum::RESPONDER->value,
                        RoleEnum::COORDINATOR->value
                    ]);
                }));
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Admin\Resources\UserResource\RelationManagers\ResponderTypesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
