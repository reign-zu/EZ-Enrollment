<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
>>>>>>> main

class Subject extends Model
{
    use HasFactory;

<<<<<<< HEAD
    protected $fillable = ['subject_code', 'subject_name', 'description'];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
=======
    protected $fillable = [
        'subject_code',
        'subject_name',
        'description',
        'units',
        'capacity',
        'schedule_day',
        'start_time',
        'end_time',
        'teacher_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'units' => 'integer',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'subject_prerequisites',
            'subject_id',
            'prerequisite_id',
        );
    }

    public function requiredFor(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'subject_prerequisites',
            'prerequisite_id',
            'subject_id',
        );
    }
>>>>>>> main
}
