<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmergencyType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'color',
        'parent_id',
    ];

    /**
     * Get the parent emergency type (for sub-types)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(EmergencyType::class, 'parent_id');
    }

    /**
     * Get all sub-types for this emergency type
     */
    public function subTypes(): HasMany
    {
        return $this->hasMany(EmergencyType::class, 'parent_id');
    }

    /**
     * Get all responder types for this emergency type
     */
    public function responderTypes(): HasMany
    {
        return $this->hasMany(ResponderType::class);
    }

    /**
     * Check if this is a main type (no parent)
     */
    public function isMainType(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Check if this is a sub-type (has parent)
     */
    public function isSubType(): bool
    {
        return !is_null($this->parent_id);
    }

    /**
     * Get the count of sub-types
     */
    public function getSubTypesCountAttribute(): int
    {
        return $this->subTypes()->count();
    }

    /**
     * Scope to get only main types
     */
    public function scopeMainTypes($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope to get only sub-types
     */
    public function scopeSubTypes($query)
    {
        return $query->whereNotNull('parent_id');
    }
}
