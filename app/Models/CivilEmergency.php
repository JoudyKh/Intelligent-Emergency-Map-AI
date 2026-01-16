<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\TimestampsFormatTrait;
class CivilEmergency extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia , TimestampsFormatTrait;

    protected $fillable = [
        'title',
        'description',
        'civil_emergency_type_id',
        'city_id',
        'user_id',
        'priority',
    ];

    protected $casts = [
        'priority' => 'integer',
    ];

    public function civilEmergencyType(): BelongsTo
    {
        return $this->belongsTo(CivilEmergencyType::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images');
    }

    public function scopeFilters($query,$filters)
    {
        return $query->when(isset($filters['city_id']),function($query)use($filters){
            $query->where('city_id',$filters['city_id']);
        })->when(isset($filters['civil_emergency_type_id']),function($query)use($filters){
            $query->where('civil_emergency_type_id',$filters['civil_emergency_type_id']);
        })->when(isset($filters['priority']),function($query)use($filters){
            $query->where('priority',$filters['priority']);
        });
    }
}
