<?php

namespace App\Traits;

trait TimestampsFormatTrait
{
    public function getCreatedAtAttribute($value): string|null
    {
        if ($value == null) {
            return null;
        }
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i');
    }

    public function getUpdatedAtAttribute($value): string|null
    {
        if ($value == null) {
            return null;
        }
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i');
    }
}
