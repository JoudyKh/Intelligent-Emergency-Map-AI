<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ResponderType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'emergency_type_id',
    ];

    /**
     * Get the emergency type this responder type belongs to
     */
    public function emergencyType(): BelongsTo
    {
        return $this->belongsTo(EmergencyType::class);
    }

    /**
     * Get the users assigned to this responder type
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'responder_type_user')
                    ->using(ResponderTypeUser::class)
                    ->withTimestamps();
    }
}
