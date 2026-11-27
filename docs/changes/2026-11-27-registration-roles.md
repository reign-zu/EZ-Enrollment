Adapted login handling to the archive's Laravel Breeze pattern with validated requests, throttling, and session regeneration.
Protected the dashboard behind authentication and added a Student/Teacher registration selector; only those validated role values can be persisted.
Added feature tests for throttling, dashboard access, both account roles, and rejection of unsupported roles.
Files changed: `app/Http/Controllers/AuthController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `resources/views/auth/register.blade.php`, and `tests/Feature/AuthenticationTest.php`.
No design or styling was added.
