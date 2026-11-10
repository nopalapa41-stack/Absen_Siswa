<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'department_head_id',
    ];

    // Relations
    public function head(): BelongsTo
    {
        return $this->belongsTo(User::class, 'department_head_id');
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class);
    }

    // Aggregates used by the Department Ledgers cards
    public function scopeWithLedgerCounts($query)
    {
        return $query->withCount('schoolClasses as total_classes')
            ->withCount(['schoolClasses as total_students' => function ($q) {
                $q->join('students', 'students.school_class_id', '=', 'school_classes.id');
            }]);
    }
}
