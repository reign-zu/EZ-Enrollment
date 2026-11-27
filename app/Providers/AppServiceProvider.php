<?php

namespace App\Providers;

<<<<<<< HEAD
=======
use App\Models\Enrollment;
use App\Models\Subject;
use App\Policies\EnrollmentPolicy;
use App\Policies\SubjectPolicy;
use Illuminate\Support\Facades\Gate;
>>>>>>> main
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
<<<<<<< HEAD
        //
=======
        Gate::policy(Subject::class, SubjectPolicy::class);
        Gate::policy(Enrollment::class, EnrollmentPolicy::class);
>>>>>>> main
    }
}
