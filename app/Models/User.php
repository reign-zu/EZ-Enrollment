<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
<<<<<<< HEAD
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Enrollment;
use App\Models\DropRequest;
use App\Models\AuditLog;

#[Fillable(['name', 'email', 'password', 'role'])]
=======
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'course', 'is_active'])]
>>>>>>> main
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
<<<<<<< HEAD
        ];
    }

    public function enrollments()
=======
            'is_active' => 'boolean',
        ];
    }

    public function enrollments(): HasMany
>>>>>>> main
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

<<<<<<< HEAD
    public function dropRequests()
=======
    public function dropRequests(): HasMany
>>>>>>> main
    {
        return $this->hasMany(DropRequest::class, 'student_id');
    }

<<<<<<< HEAD
    public function reviewedDropRequests()
=======
    public function reviewedDropRequests(): HasMany
>>>>>>> main
    {
        return $this->hasMany(DropRequest::class, 'reviewed_by');
    }

<<<<<<< HEAD
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
=======
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function teachingSubjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    public function dropLogs(): HasMany
    {
        return $this->hasMany(DropLog::class, 'student_id');
    }

    public function performedDropLogs(): HasMany
    {
        return $this->hasMany(DropLog::class, 'dropped_by');
    }
>>>>>>> main
}
