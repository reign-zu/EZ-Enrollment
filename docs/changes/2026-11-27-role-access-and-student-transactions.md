Made the registration course field required for students and absent/prohibited for teachers; added an authenticated dashboard logout form that stays visible in the wrapping navigation.
Restricted subject creation/editing/deletion to teachers who own the subject, while students can browse active subjects and request enrollment.
Implemented student enrollment/drop/cancel routes, teacher approval/rejection for owned subjects, business-rule checks, seat counting, and atomic drop/audit logging.
Files changed: `app/Http/`, `app/Domain/Enrollment/`, `app/Services/`, `app/Policies/`, `app/Enums/`, `routes/web.php`, `resources/views/`, and focused feature tests.
No new visual design or dependency was added.
