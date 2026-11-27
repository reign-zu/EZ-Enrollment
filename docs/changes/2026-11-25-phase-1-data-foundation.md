Established the enrollment data foundation: user/subject fields, prerequisites, enrollment decision timestamps, drop logs, and audit details.
Updated Eloquent models and seeded two teachers, three students, ten subjects, prerequisites, and example enrollment/drop states.
Reordered legacy foreign keys and removed duplicate base-table definitions so fresh installs can migrate in dependency order.
Files changed: `app/Models/`, `database/migrations/`, `database/seeders/`, and `database/factories/UserFactory.php`.
Laravel Boost setup enabled the repository's generated guidelines in `CLAUDE.md` and `boost.json`; no dependency was added.
No routes, controllers, or UI were added; see `docs/ERD.md` and `docs/CLASS_DIAGRAM.md` for the phase-one schema.
