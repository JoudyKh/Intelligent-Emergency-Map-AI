<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FCMToken extends Model
{
    protected $table = 'fcm_tokens';

    protected $fillable = [ 
        'user_id',
        'token',
        'device_id',
        'locale',
        'platform',
        'ip_address',
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
