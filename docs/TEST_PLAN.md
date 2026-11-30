# EZ Enroll — Test Plan, Test Cases, and Results

## 1. Objectives

Verify that the business rules, state transitions, authorization, and reports behave as specified in [REQUIREMENTS.md](REQUIREMENTS.md), and that invalid transactions are rejected without changing data.

## 2. Approach

| Item | Detail |
|---|---|
| Framework | Pest 5 with `pest-plugin-laravel` (`tests/Pest.php` binds feature tests to `Tests\TestCase`) |
| Level | Feature tests that drive HTTP routes and services against a real (test) database; `RefreshDatabase` isolates each test |
| Data | Created per test with `User::factory()`, `AcademicTerm::create()`, `Subject::create()`; the seeder is not used by tests |
| Run | `php artisan test --compact` (single file: `php artisan test tests/Feature/ReportTest.php`) |
| Manual testing | The user-manual walkthrough in [USER_MANUAL.md](USER_MANUAL.md) on the seeded database; responsive checks in a browser at phone width |
| Entry criteria | `composer install`, `.env` configured, migrations run |
| Exit criteria | All automated tests pass; manual walkthrough shows each module working for both roles |

## 3. Test cases

The suite contains **61 tests** (59 project tests + the two Laravel example tests). Each row names the test as written in `tests/`.

### 3.1 Authentication and registration — `tests/Feature/AuthenticationTest.php` (11)

| ID | Test | Expected |
|---|---|---|
| AUTH-01 | homepage shows the title above horizontal login and registration links | Guest home page shows the brand and Log in / Register links |
| AUTH-02 | guests are redirected from the dashboard to login | 302 to `/login` |
| AUTH-03 | an active user can log in and log out | Login reaches dashboard; logout ends session |
| AUTH-04 | inactive users cannot log in | Rejected with an error |
| AUTH-05 | login throttles repeated failed attempts | Locked out after repeated failures |
| AUTH-06 | registration creates and authenticates a student account | Student created, logged in |
| AUTH-07 | student registration requires a course | Validation error |
| AUTH-08 | registration creates a teacher account when teacher is selected | Teacher created |
| AUTH-09 | teacher registration does not accept a course | Validation error |
| AUTH-10 | registration rejects duplicate emails and mismatched passwords | Validation errors, no user created |
| AUTH-11 | registration rejects roles other than student or teacher | Validation error |

### 3.2 Enrollment business rules and transactions — `tests/Feature/EnrollmentWorkflowTest.php` (20)

| ID | Test | Rule / expected |
|---|---|---|
| ENR-01 | enrollment rule inheritance enforces a shared student-role precondition | Parent `check()` rejects non-students (inheritance) |
| ENR-02 | students can request enrollment during an open term and duplicate requests are rejected | Pending row + audit entry; second request refused |
| ENR-03 | students cannot request a subject assigned to a future or inactive term | `AcademicTermRule` |
| ENR-04 | full and inactive subjects cannot be requested | `CapacityRule` (encapsulated `SeatCounter`), `ActiveSubjectRule` |
| ENR-05 | students cannot request an active subject without a teacher owner | `ActiveSubjectRule` |
| ENR-06 | students cannot request subjects before completing prerequisites | `PrerequisiteRule` |
| ENR-07 | all prerequisites must be completed before enrollment is allowed | `PrerequisiteRule` with several prerequisites |
| ENR-08 | schedule conflicts block enrollment requests | `ScheduleConflictRule` |
| ENR-09 | teachers can approve their own pending requests and cannot decide another teacher requests | Valid `pending → enrolled/rejected`; ownership enforced |
| ENR-10 | teachers cannot submit student enrollment requests | Role check |
| ENR-11 | only pending enrollment requests can be decided | Invalid state transition rejected |
| ENR-12 | students can drop their own enrollment and drop history is recorded | `enrolled → dropped`, `drop_logs` + audit |
| ENR-13 | teachers can drop students from their own subjects and their names are logged | Teacher drop with reason |
| ENR-14 | dropping an enrollment frees a seat for another student | `SeatCounter::releaseSeat()` effect |
| ENR-15 | students cannot drop another students enrollment | Authorization |
| ENR-16 | teachers cannot drop an enrollment from another teachers subject | Authorization |
| ENR-17 | pending requests can be cancelled without creating drop logs | Cancel path |
| ENR-18 | drop logging failure rolls back the enrollment drop and drop log | Transaction atomicity |
| ENR-19 | student dashboard lists enrolled subjects and excludes pending requests | Dashboard scope |
| ENR-20 | teacher dashboard lists enrolled students in owned subjects with drop actions | Dashboard scope |

### 3.3 Subjects, search, and authorization — `tests/Feature/SubjectAuthorizationTest.php` (11)

| ID | Test | Expected |
|---|---|---|
| SUB-01 | students can search and filter subjects while pagination keeps filters | Search/filter/pagination |
| SUB-02 | students see future-term subjects as not available yet without a request action | Availability display |
| SUB-03 | students can browse active subjects but do not see management controls | Role-based UI |
| SUB-04 | enrolled students can drop subjects directly from the subject list | Drop from list |
| SUB-05 | pending students can cancel requests directly from the subject list | Cancel from list |
| SUB-06 | students cannot view active subjects without a teacher owner | Policy `view` |
| SUB-07 | students cannot access subject create edit update or delete actions | 403 |
| SUB-08 | teachers create subjects assigned to themselves | Create + ownership |
| SUB-09 | teachers cannot edit or delete subjects owned by another teacher | 403 |
| SUB-10 | teachers can edit and delete subjects they own | Update/delete |
| SUB-11 | teachers only see and view subjects they own | Scope |

### 3.4 Academic terms — `tests/Feature/AcademicTermTest.php` (4)

| ID | Test | Expected |
|---|---|---|
| TRM-01 | teachers can create academic terms and prevent duplicate year-semester pairs | Create; duplicate refused |
| TRM-02 | academic term dates must be valid and ordered | Validation error |
| TRM-03 | students cannot manage academic terms | 403 |
| TRM-04 | a term assigned to a subject cannot be deleted | Delete refused with message |

### 3.5 Reports — `tests/Feature/ReportTest.php` (5)

| ID | Test | Expected |
|---|---|---|
| RPT-01 | teachers can view their enrollment report and print controls | Report page and print button |
| RPT-02 | drop report applies inclusive date filters and only includes the teacher own subjects | Date filter + scoping |
| RPT-03 | enrollment report applies the selected dates to current enrollment counts | Date filter on `enrolled_at` |
| RPT-04 | students cannot access teacher reports | 403 |
| RPT-05 | drop report rejects a date range whose start is after its end | Validation error |

### 3.6 Profile and account — `tests/Feature/ProfileTest.php` (8)

| ID | Test | Expected |
|---|---|---|
| PRF-01 | students can update their profile and see the profile link on the dashboard | Update + link |
| PRF-02 | teachers can update their profile without changing their role or activation status | No privilege change |
| PRF-03 | profile updates require a course for students and prohibit it for teachers | Validation |
| PRF-04 | guests cannot access profile editing | Redirect to login |
| PRF-05 | students and teachers can change passwords after confirming their current password | Password updated |
| PRF-06 | password changes require the current password and matching confirmation | Validation |
| PRF-07 | students and teachers can deactivate their accounts and are signed out | `is_active = false`, audit entry, logout |
| PRF-08 | deactivation requires the correct current password | Rejected |

### 3.7 Framework smoke tests (2)

`tests/Feature/ExampleTest.php` and `tests/Unit/ExampleTest.php` are Laravel starter tests.

## 4. Manual test cases (to run during the demo)

| ID | Steps | Expected |
|---|---|---|
| MAN-01 | Log in as `student.one`; open Subjects; request CS102 without completing CS101 | Error: prerequisites required |
| MAN-02 | Request a subject whose schedule overlaps an enrolled one | Error: schedule overlap |
| MAN-03 | Request a subject, then log in as its teacher and approve it | Student sees it under Enrolled Subjects; Log shows the approval |
| MAN-04 | As a teacher, drop a student with a reason | Seat freed; Log shows the drop and actor |
| MAN-05 | Reports: set from/to dates and press print | Filtered tables; print layout hides controls |
| MAN-06 | Open a teacher URL (e.g. `/reports`) as a student | 403 |
| MAN-07 | View key pages at phone width (≈375 px) | No horizontal scrolling of the main content; controls usable |

## 5. Results

| Run | Date | Command | Result | Recorded by |
|---|---|---|---|---|
| Previous full run, as recorded in the project documentation | 2026-11-29 | `php artisan test --compact` | 61 passed, 375 assertions | project documentation |
| Run for the final submission | _fill in_ | `php artisan test --compact` | _fill in_ | _fill in_ |

The test count in the repository (61 `test()` definitions) matches the previously recorded total. These documents were revised without running the suite (dependencies were not installed in the environment used to revise them), so **re-run the tests and record the final result in the table above before submitting.** Record manual results (MAN-01 … MAN-07) here as pass/fail with the date and tester.
