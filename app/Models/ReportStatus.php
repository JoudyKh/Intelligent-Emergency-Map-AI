<?php

namespace App\Models;

use App\Enums\ReportStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'status',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'status' => ReportStatusEnum::class,
    ];

    /**
     * Get the report that owns the status
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the user who created the status
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
