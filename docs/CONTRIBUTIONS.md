# Individual Contribution Log

The assignment grades **Individual contribution (Git evidence)** out of 10 points and requires that "all students must make meaningful, verifiable contributions recorded in Git history." This log has two parts: (1) what the Git history of <https://github.com/reign-zu/EZ-Enrollment> currently shows, generated from `git log`, and (2) a table each member completes with the work they personally did and can explain.

## 1. What Git currently shows (as of 2026-11-30)

| Author (as recorded in Git) | Commits | Where |
|---|---|---|
| `reign-zu` (also appears as `REIGN` on GitHub merge commits) | 10 on `main` | `main` |
| `Dea` | 1 | branch `dea` — **not merged into `main`** |
| (no commits attributed to a third member) | 0 | branches `mike` and `rainier` exist but contain only commits authored by `reign-zu` |

Commit history on `main`:

| Date | Commit | Author | Summary |
|---|---|---|---|
| 2026-11-27 | `f42dd8d` | reign-zu | Initial commit (Laravel project, migrations, models, tests) |
| 2026-11-27 | `90ed2b0` | reign-zu | Added README |
| 2026-11-27 | `6f140cb` | reign-zu | Added changes in resources (views) |
| 2026-11-27 | `6b2214d` | reign-zu | Added domain, services, policies, tests, docs (no UI yet) |
| 2026-11-27 | `fb11038` / `6ff5b80` | reign-zu / REIGN | Merge of `rainier` into `main` (PR #1) |
| 2026-11-30 | `6720dc5` | reign-zu | More feature implementation (academic terms, search, report filters, docs) |
| 2026-11-30 | `c6ab9cd` | reign-zu | Added UI (stylesheet and views) and fixes |
| 2026-11-30 | `c205b1e` | REIGN | Merge of PR #2 |
| 2026-11-29 | `8b92f65` | Dea | "Update enrollment system" — on branch `dea`: registration changes (`AuthController`), migration adding student details to `users`, and a Blade UI pass over the views; **unmerged** |

**Important:** Section 11 of the assignment says individual grades depend on Git evidence, and section 12 expects each student to be prepared for defense. As of this log, the history is dominated by a single account, and two of the three members have little or no attributable Git work on `main`. Members should (a) commit their own work under their own GitHub identity (`git config user.name` / `user.email` set to their own account), (b) merge or open pull requests for existing branches, and (c) avoid committing on behalf of someone else. Do not rewrite or relabel history to change attribution — the log must stay truthful.

## 2. Member contribution table (complete this)

Fill in only what each member actually did. Link commits, pull requests, or files so a reader can verify it.

### ESCOTO, Michael Ray Angelo Atibula

| Area | What I did | Commits / PRs / files | Can explain? |
|---|---|---|---|
| _e.g. module, class, test, doc_ | | | |

### SABADO, Rainier Lloyd Javier

| Area | What I did | Commits / PRs / files | Can explain? |
|---|---|---|---|
| | | | |

### SANCHEZ, Princes Dea Flores

| Area | What I did | Commits / PRs / files | Can explain? |
|---|---|---|---|
| _e.g. branch `dea`, commit `8b92f65`_ | | | |

## 3. Suggested ownership for the defense

The defense lets each member answer independently on: class vs. object, encapsulation, inheritance, polymorphism, abstraction/interfaces, request tracing, and validation/authorization. A split that also produces clean Git history:

| Area | Files | Possible owner |
|---|---|---|
| Domain rules and OOP (encapsulation, inheritance, polymorphism, abstraction) | `app/Domain/**`, `app/Services/EnrollmentService.php` | _member 1_ |
| Transactions, drops, audit, reports | `app/Services/DropService.php`, `ReportService.php`, `AuditLog`, `DropLog`, reports views | _member 2_ |
| Master data, authentication, authorization, UI | `SubjectController`, `AcademicTermController`, `AuthController`, policies, middleware, `resources/views/**`, `public/css/**` | _member 3_ |
| Tests and documentation | `tests/**`, `docs/**`, `README.md` | shared |

This is a suggestion only; assign real owners by who actually did the work, and have each member make their own commits for it.
