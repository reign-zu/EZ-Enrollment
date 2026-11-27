# EZ Enroll

EZ Enroll is a Laravel student-enrollment system for the CS06 OOP Final Project, Group 10. Students browse subjects and request enrollment; teachers review requests, manage their own subjects, and record drops. The application demonstrates application-specific OOP through enrollment rules, controlled seat counting, and transactional workflows.

## Features

- Separate student and teacher roles with role middleware and policies.
- Subject creation, editing, and deletion for the owning teacher.
- Student enrollment requests with duplicate, prerequisite, capacity, active-subject, and schedule checks.
- Teacher approval or rejection of pending requests.
- Student cancellation of pending requests and student/teacher drops of enrolled subjects.
- Drop history that records the student, subject, actor, actor role, date, and optional reason.
- Teacher dashboard roster, profile/password management, and account deactivation.
- Teacher reports for current enrollment versus capacity and date-filtered drops, with browser printing.
- Audit events for enrollment requests, decisions, cancellations, drops, and account deactivation.

The **Log** lists individual approval and drop events. **Reports** summarize current seat occupancy or filter drop history by date.

## Requirements

- PHP 8.3 or later and Composer.
- MySQL or MariaDB.
- Node.js and npm for compiling frontend assets.
- Git.

## Local setup (Windows / Laragon)

1. Clone the repository and enter the project folder:

   ```powershell
   git clone https://github.com/reign-zu/EZ-Enroll-System.git
   Set-Location EZ-Enroll-System
   ```

2. Install PHP dependencies and create the local environment file:

   ```powershell
   composer install
   Copy-Item .env.example .env
   ```

3. Create a MySQL/MariaDB database named `ez_enroll`. In `.env`, set `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=ez_enroll`, and your local database username and password. Generate the application key:

   ```powershell
   php artisan key:generate
   ```

4. Create the tables and sample data, then build the frontend assets:

   ```powershell
   php artisan migrate --seed
   npm install
   npm run build
   ```

5. Start the development server:

   ```powershell
   php artisan serve
   ```

   Open the local URL printed by Artisan. With Laragon, you can instead start the project through Laragon after configuring its virtual host.

Do not copy a real `.env` file into source control. The committed `.env.example` is a sanitized sample; put your local database credentials in `.env` only. Do not use the demonstration accounts outside a local development database.

## Demonstration accounts

The seeder creates sample accounts with the following local-only credentials:

| Role | Email | Password |
|---|---|---|
| Teacher | `teacher.one@example.test` | `password` |
| Student | `student.one@example.test` | `password` |

These are predictable seed credentials, not production credentials.

## Tests

Run the automated suite with:

```powershell
php artisan test --compact
```

The feature tests cover authentication and inactive accounts, role access, subject ownership, enrollment rules and state transitions, drops and audit records, reports, and account profile actions. The latest recorded run passed **52 tests and 334 assertions**.

## Project documentation

- [Implementation summary](docs/IMPLEMENTATION_SUMMARY.md) — implemented workflows, architecture, OOP evidence, and remaining work.
- [OOP mapping](docs/OOP_MAPPING.md) — exact classes and methods demonstrating the OOP principles.
- [Class diagram](docs/CLASS_DIAGRAM.md) — implemented application classes and relationships.
- [ERD](docs/ERD.md) — database entities and relationships.
- [Editable draw.io ERD](docs/EZ-Enroll-ERD.drawio).
- [Development log](docs/LOG.md) — chronological project changes.

## Main technologies and third-party packages

- PHP and Laravel for the application.
- Blade for server-rendered pages.
- Tailwind CSS and Vite are configured for frontend assets; most pages remain minimally styled.
- Pest for automated tests.
- Laravel Boost, Faker, Mockery, and Pint are development/testing tools.

The dependency manifests, `composer.json` and `package.json`, are the complete source of dependency details. Any external libraries used in the submitted project should be acknowledged in the final report.

## Current scope notes

- Subject browsing currently has pagination but not a subject search control.
- User profile editing and self-deactivation exist; there is no administrator interface for managing or reactivating accounts.
- Subject forms currently expose only basic subject fields; capacity and schedule management should be completed before claiming full master-data coverage.
- Enrollment-versus-capacity is a current snapshot; the drops report has the date-range filter.
- Responsive layouts and the final submission materials (user manual, screenshots, test plan/results, and individual contribution records) still need completion.

See the implementation summary for the current compliance status and recommended next steps.
