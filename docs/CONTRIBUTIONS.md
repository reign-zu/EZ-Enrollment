# Individual Contribution Log

The assignment grades **Individual contribution (Git evidence)** out of 10 points and requires that "all students must make meaningful, verifiable contributions recorded in Git history." This log is based on the branches and commits of <https://github.com/reign-zu/EZ-Enrollment> as of 2026-11-30, and it is generated from `git log`, not from memory. The "who is this?" column is for the group to confirm; Git only records the commit author name.

## 1. Branch summary

| Branch | Named after | Commit author(s) | Commits not in `main` | State |
|---|---|---|---|---|
| `main` | — | `reign-zu` (10 commits; `REIGN` on the two GitHub merge commits) | — | Current submission code |
| `rainier` | Rainier Lloyd Javier **Sabado** | `reign-zu` | 0 (fully merged; PR #1 came from this branch) | Contains the main body of work |
| `mike` | Michael Ray Angelo **Escoto** | none of its own | 0 | Points at commit `90ed2b0` (the early README commit). **No work of its own.** |
| `dea` | Princes **Dea** Flores Sanchez | `Dea` (1 commit) | 1 (`8b92f65`) | **Not merged** into `main` |

Branch names are the group's convention; Git itself does not tie a branch to a person. All work on `rainier` and `main` was committed under the GitHub account **`reign-zu`**. If that account is Rainier's, the table in section 2 is his work; if it is shared or belongs to someone else, the group should say so here.

## 2. Commits by branch

### `rainier` / `main` (author `reign-zu`)

| Date | Commit | What it added |
|---|---|---|
| 2026-11-27 | `f42dd8d` | Initial Laravel project: 11 migrations, six models, controllers, 10 views, storage skeleton (89 files) |
| 2026-11-27 | `90ed2b0` | `README.md` |
| 2026-11-27 | `6f140cb` | Blade view changes and `resources/css` / `resources/js` (15 files) |
| 2026-11-27 | `6b2214d` | Enrollment domain (`app/Domain`), services, policies, role middleware, controllers, further migrations, feature tests, `docs/changes/*` (134 files) |
| 2026-11-27 | `c032772`, `fb11038`, `6ff5b80` | Merge of `main` into `rainier`; PR #1 merged to `main` |
| 2026-11-30 | `6720dc5` | Academic terms rule and controller, subject search/filters, report date filters, `AcademicTermRule`, updated tests (38 files) |
| 2026-11-30 | `c6ab9cd` | UI: `public/css/ez-enroll-ui.css` and 16 Blade views |
| 2026-11-30 | `c205b1e` | PR #2 merge |

### `dea` (author `Dea`, unmerged)

| Date | Commit | What it added |
|---|---|---|
| 2026-11-29 | `8b92f65` "Update enrollment system" | `AuthController` registration changes (+74 lines); migration `2026_11_29_135720_add_student_details_to_users_table.php`; Tailwind-based Blade pages for terms, auth, log, pending requests, profile, reports, subjects, and the welcome page (19 files, 4,806 insertions) |

This commit branches from `90ed2b0`, so it does not include the services, domain rules, or tests on `main`. Its migration and views are **not present in `main`**, so the running application does not use them.

### `mike`

No commits of its own.

## 3. Assessment

- **Evidence is uneven.** One account carries virtually all of `main`; one member has a single unmerged commit; one has none. Under Sections 10–12 of the assignment (individual grade partly from Git evidence), this is the largest risk to the group.
- **Nothing here should be altered after the fact.** Do not rewrite history, re-author commits, or commit under another person's identity. Fix it going forward.

### Recommended next steps

1. Escoto: set your own `git config user.name` / `user.email`, then do real work on `mike` (see section 5) and commit it under your own identity.
2. Sanchez: rebase or merge `dea` onto current `main`, resolve conflicts, and open a pull request, or tell the group which parts of that commit should be kept. Confirm whether its migration and registration changes are wanted; they currently diverge from `main`.
3. Whoever uses `reign-zu`: say in section 4 which member that account belongs to.
4. Each member makes pull requests for remaining work (screenshots, test results, docs, UI fixes) so authorship shows in the history.

## 4. Member contribution table (complete this)

Fill in only what each member actually did and can explain. Link commits, PRs, or files.

| Member | GitHub account / Git author name | Branch | Work done (verifiable) | Commits / PRs |
|---|---|---|---|---|
| ESCOTO, Michael Ray Angelo Atibula | `michaelraescoto03` | `mike` | _none recorded yet_ | _fill in_ |
| SABADO, Rainier Lloyd Javier | `reign-zu`_ | `rainier` | _fill in_ | `f42dd8d` … `c6ab9cd` if confirmed |
| SANCHEZ, Princes Dea Flores | `Dea` | `dea` | Registration changes, student-details migration, Blade UI pass (unmerged) | `8b92f65` |

## 5. Suggested remaining work to split (so each member has verifiable commits)

| Task | Files | Suggested branch |
|---|---|---|
| Admin user management with activate/deactivate (closes the User Management and three-entity CRUD gaps), with tests | `app/Http/Controllers`, `routes/web.php`, views, `tests/Feature` | `mike` |
| Merge and reconcile `dea`; responsive review of every page at phone width | `resources/views/**`, `public/css/ez-enroll-ui.css`, `AuthController` | `dea` |
| Audit logging for subject/term CRUD, remove or document `drop_requests`, final test run and screenshots | `app/Http/Controllers`, `AuditLog`, `docs/` | `rainier` |

These are suggestions; assign them by agreement, and have each person commit their own work.