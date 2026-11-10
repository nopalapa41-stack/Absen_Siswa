<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasscodeAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_session_id',
        'student_id',
        'entered_passcode',
        'is_valid',
        'flag_reason',
        'ip_address',
        'attempted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_valid' => 'boolean',
            'attempted_at' => 'datetime',
        ];
    }

    // Relations
    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Scopes
    public function scopeFlagged($query)
    {
        return $query->where('is_valid', false);
    }

    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('attempted_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }
}
