<?php

namespace App\Models;

use App\Enums\PhoneTypeEnum;
use App\Enums\RoleEnum;
use App\Traits\TimestampsFormatTrait;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Facades\DB;
use App\Traits\CustomNotifiableTrait;
#[ObservedBy(UserObserver::class)]
class User extends Authenticatable implements HasMedia, FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, CustomNotifiableTrait, HasRoles, InteractsWithMedia, HasApiTokens, TimestampsFormatTrait;

    protected $with = ['roles'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'remember_token',
    ];
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class);
    }

    public function FCMTokens(): HasMany
    {
        return $this->hasMany(FCMToken::class);
    }

    public function routeNotificationForFcm(): array
    {
        if (!$this->relationLoaded('FCMTokens')) {
            $this->load('FCMTokens');
        }

        return $this->FCMTokens->map(function ($token) {
            return [
                'token' => $token->token,
                'locale' => $token->locale,
            ];
        })->toArray();
    }



    public function responderTypes(): BelongsToMany
    {
        return $this->belongsToMany(ResponderType::class, 'responder_type_user')
            ->using(ResponderTypeUser::class)
            ->withTimestamps();
    }

    public function responderType(): HasOneThrough
    {
        return $this->hasOneThrough(ResponderType::class, ResponderTypeUser::class, 'user_id', 'id', 'id');
    }

    public function civilEmergencies(): HasMany
    {
        return $this->hasMany(CivilEmergency::class);
    }

    public function location(): MorphOne
    {
        return $this->morphOne(Location::class, 'model');
    }

    public function authPhone(): HasOne
    {
        return $this->hasOne(Phone::class)
            ->where('type', PhoneTypeEnum::AUTH->value)
            ->latest();
    }

    public function scopeResponders(Builder $builder)
    {
        return $builder->whereHas('roles', function ($role) {
            $role->where('name', RoleEnum::RESPONDER->value);
        });
    }

    /**
     * Scope to filter users by location and calculate distance
     */
    public function scopeWithLocationFilter(Builder $query, array $locationFilters = [])
    {
        // Always ensure users have location
        $query->whereHas('location');

        // If location coordinates are provided, add distance calculation and filtering
        if (isset($locationFilters['lat']) && isset($locationFilters['lon'])) {
            $userLat = (float) $locationFilters['lat'];
            $userLon = (float) $locationFilters['lon'];

            // Add distance calculation using Haversine formula
            $query->addSelect(DB::raw("(
                6371 * acos(
                    cos(radians($userLat)) *
                    cos(radians(locations.lat)) *
                    cos(radians(locations.lon) - radians($userLon)) +
                    sin(radians($userLat)) *
                    sin(radians(locations.lat))
                ) AS distance
            "));

            // Filter by radius if provided
            if (isset($locationFilters['radius_in_m'])) {
                $radiusKm = $locationFilters['radius_in_m'] / 1000;
                $query->whereRaw("(
                    6371 * acos(
                        cos(radians($userLat)) *
                        cos(radians(locations.lat)) *
                        cos(radians(locations.lon) - radians($userLon)) +
                        sin(radians($userLat)) *
                        sin(radians(locations.lat))
                    )
                ) <= ?", [$radiusKm]);
            }

            // Order by distance (closest first)
            $query->orderByRaw('distance ASC');
        }

        return $query;
    }

    public function getLastLoginAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i');
    }

    public function getLastActiveAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i');
    }

    public function getRolesAttribute()
    {
        return $this->roles()->get();
    }

    public function registerMediaCollections(Media $media = null): void
    {
        $this->addMediaCollection('profile_image')
            ->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->height(100)
            ->sharpen(10);

        $this->addMediaConversion('medium')
            ->width(300)
            ->height(300)
            ->sharpen(10);
    }

    public function participationRequests(): HasMany
    {
        return $this->hasMany(ParticipationRequest::class, 'responder_id');
    }

    public function scopeCoordinators(Builder $builder)
    {
        return $builder->whereHas('roles', function ($role) {
            $role->where('name', RoleEnum::COORDINATOR->value);
        });
    }

}
