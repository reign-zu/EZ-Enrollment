<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DropLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'enrollment_id',
        'student_id',
        'subject_id',
        'dropped_by',
        'dropped_by_role',
        'reason',
        'dropped_at',
    ];

    protected function casts(): array
    {
        return [
            'dropped_at' => 'datetime',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function droppedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dropped_by');
    }
}
