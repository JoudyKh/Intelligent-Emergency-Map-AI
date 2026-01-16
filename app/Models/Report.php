<?php

namespace App\Models;

use App\Enums\ReportStatusEnum;
use App\Services\V1\Report\LatestStateQueryBuilder;
use App\Services\V1\Report\LatestLocationQueryBuilder;
use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\DB;

class Report extends Model
{
    use HasFactory,TimestampsFormatTrait;

    protected $fillable = [
        'initiator_id',
    ];

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiator_id');
    }

    /**
     * Get all statuses for this report
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(ReportStatus::class);
    }

    /**
     * Get the latest status for this report
     */
    public function latestStatus(): HasOne
    {
        return $this->hasOne(ReportStatus::class)->latestOfMany();
    }

    /**
     * Get the latest state from the report's conversation
     */
    public function scopeWithLatestState($query)
    {
        return LatestStateQueryBuilder::addLatestStateSelect($query);
    }

    /**
     * Get the latest location from the report's conversation
     */
    public function scopeWithLatestLocation($query)
    {
        return LatestLocationQueryBuilder::addLatestLocationSelect($query);
    }

    /**
     * Get the latest status for this report
     */
    public function scopeWithLatestStatus($query)
    {
        return $query->with('latestStatus');
    }

    public function scopeActive($query)
    {
        $query->whereDoesntHave('latestStatus', function ($q) {
            $q->whereIn('status', [ReportStatusEnum::DELETED->value, ReportStatusEnum::CLOSED->value]);
        });
    }

    public function scopeFilters($query, array $filters)
    {
        // Filter by status if provided
        return $query->when(
            isset($filters['statuses']) && is_array($filters['statuses']),
            function ($query) use ($filters) {
                $statuses = $filters['statuses'];
                $query->when(
                    !empty($statuses) && !in_array('all', $statuses),
                    function ($query) use ($statuses) {
                        $query->whereHas('latestStatus', function ($q) use ($statuses) {
                            $q->whereIn('status', $statuses);
                        });
                    }
                );
            }
        )->when(
            isset($filters['date_from']),
            function ($query) use ($filters) {
                $query->where('created_at', '>=', $filters['date_from']);
            }
        )->when(
            isset($filters['date_to']),
            function ($query) use ($filters) {
                $query->where('created_at', '<=', $filters['date_to']);
            }
        );
    }

    /**
     * Get the conversation related to this report
     */
    public function conversation(): MorphOne
    {
        return $this->morphOne(Conversation::class, 'topic');
    }

    /**
     * Get the latest state data as array
     */
    public function getLatestStateData(): ?array
    {
        return $this->latestState?->json;
    }

    /**
     * Get the latest location data as array
     */
    public function getLatestLocationData(): ?array
    {
        return is_string($this->latest_location_data)
            ? json_decode($this->latest_location_data, true)
            : $this->latest_location_data;
    }

    public function participationRequests(): HasMany
    {
        return $this->hasMany(ParticipationRequest::class, 'report_id');
    }
}
