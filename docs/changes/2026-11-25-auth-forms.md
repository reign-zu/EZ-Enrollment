Added plain login and registration pages linked from the existing welcome dashboard navigation.
Implemented login, student registration, and logout routes; inactive accounts are rejected at login.
Added feature tests for route links, successful auth, inactive-user rejection, and registration validation.
Files changed: `routes/web.php`, `app/Http/Controllers/AuthController.php`, `resources/views/auth/`, and `tests/Feature/AuthenticationTest.php`.
No visual styling or dashboard redesign was added.
