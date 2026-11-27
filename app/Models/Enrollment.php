<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
>>>>>>> main

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
<<<<<<< HEAD
        'academic_term_id',
        'status',
=======
        'decided_by',
        'status',
        'requested_at',
        'decided_at',
>>>>>>> main
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
<<<<<<< HEAD
=======
            'status' => EnrollmentStatus::class,
            'requested_at' => 'datetime',
            'decided_at' => 'datetime',
>>>>>>> main
            'enrolled_at' => 'datetime',
        ];
    }

<<<<<<< HEAD
    public function student()
=======
    public function student(): BelongsTo
>>>>>>> main
    {
        return $this->belongsTo(User::class, 'student_id');
    }

<<<<<<< HEAD
    public function subject()
=======
    public function subject(): BelongsTo
>>>>>>> main
    {
        return $this->belongsTo(Subject::class);
    }

<<<<<<< HEAD
    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function dropRequests()
    {
        return $this->hasMany(DropRequest::class);
    }
=======
    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function dropRequests(): HasMany
    {
        return $this->hasMany(DropRequest::class);
    }

    public function dropLog(): HasOne
    {
        return $this->hasOne(DropLog::class);
    }
>>>>>>> main
}
