<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_name',
        'school_start_time',
        'late_cutoff_minutes',
        'passcode_expiration_seconds',
    ];

    // Single-row settings table helper
    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
