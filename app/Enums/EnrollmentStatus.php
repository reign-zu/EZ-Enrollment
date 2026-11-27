<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Pending = 'pending';
    case Enrolled = 'enrolled';
    case Rejected = 'rejected';
    case Dropped = 'dropped';
}
