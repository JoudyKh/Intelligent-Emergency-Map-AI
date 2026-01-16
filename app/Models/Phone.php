<?php

namespace App\Models;

use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Phone extends Model
{
    use HasFactory,SoftDeletes,TimestampsFormatTrait;

    protected $fillable = [
        'type',
        'number',
        'user_id',
        'verified_at'
    ];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
