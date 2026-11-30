<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'semester',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function isEnrollmentOpen(): bool
    {
        return $this->enrollmentAvailabilityMessage() === null;
    }

    public function enrollmentAvailabilityMessage(): ?string
    {
        $today = today()->toDateString();

        if (! $this->is_active) {
            return 'This academic term is inactive.';
        }

        if ($today < $this->start_date->toDateString()) {
            return 'Not available yet';
        }

        if ($today > $this->end_date->toDateString()) {
            return 'The enrollment period has ended.';
        }

        return null;
    }
}
