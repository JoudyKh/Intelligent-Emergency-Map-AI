<?php

namespace App\Models;

use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Location extends Model
{
    use TimestampsFormatTrait;

    protected $fillable = [
        'model_id',
        'model_type',
        'lat',
        'lon',
        'address',
    ];

    public function model(): MorphTo
    {
        return $this->morphTo();
    }
}
