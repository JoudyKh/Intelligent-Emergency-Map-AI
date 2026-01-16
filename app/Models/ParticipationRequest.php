<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'initiator_id',
        'responder_id',
        'status',
        'report_id',
    ];

    public function initiator()
    {
        return $this->belongsTo(User::class, 'initiator_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responder_id');
    }
    
    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    /**
     * Apply filters to the query
     */
    public function scopeFilters($query, array $filters)
    {
        return $query->when(
            isset($filters['status']),
            function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            }
        )->when(
            isset($filters['report_id']),
            function ($query) use ($filters) {
                $query->where('report_id', $filters['report_id']);
            }
        )->when(
            isset($filters['responder_id']),
            function ($query) use ($filters) {
                $query->where('responder_id', $filters['responder_id']);
            }
        )->when(
            isset($filters['initiator_id']),
            function ($query) use ($filters) {
                $query->where('initiator_id', $filters['initiator_id']);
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
}
