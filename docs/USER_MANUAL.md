# EZ Enroll — User Manual

For installation and demo accounts, see the [README](../README.md). The seeded accounts all use the password `password`.

## 1. Getting started (both roles)

1. **Register** — on the home page choose **Register**. Enter name, email, role (**Student** or **Teacher**), and a password (at least 8 characters, entered twice). Students must also enter their **course**; teachers cannot.
2. **Log in** — choose **Log in** and enter email and password. Five failed attempts lock the form for a short time. A deactivated account cannot log in.
3. **Navigation** — the top bar shows **EZ Enroll** (returns to your dashboard), **Log out**, **Profile**, **Subjects**, and role-specific links (below).
4. **Profile** — change your name, email (and course, for students). To change your password enter your current password and the new one twice. To **deactivate** your account, enter your current password; you are signed out and your history is kept. Reactivating an account currently requires a change in the database (there is no admin screen yet).
5. **Messages** — green/success and red/error messages appear at the top of a page. Validation errors list what to fix.

## 2. Student guide

**Dashboard** — lists the subjects you are currently enrolled in. Pending requests are not shown here.

**Subjects**

- The page has two sections: **Enrolled Subjects** and **Request Enrollment**. Each shows code, name, schedule, the teacher (*Offered By*), the academic term, and availability.
- **Search** by subject code, name, or description; **filter** by academic term and availability. Pagination keeps your filters.
- A subject in a future term shows **Not available yet** and cannot be requested.

**Request enrollment**

1. Find the subject and select **Request Enrollment**.
2. If every rule passes, the request becomes **pending** and awaits the teacher.
3. If a rule fails you see the reason, for example:
   - *This subject has reached its enrollment capacity.*
   - *You must complete the subject prerequisites first.*
   - *This subject overlaps with another subject in your schedule.*
   - *Enrollment for this subject is not currently open.*
   - *You already have a pending or active enrollment for this subject.*

**Cancel or drop**

- **Cancel Request** removes a pending request.
- **Drop Subject** drops an enrolled subject (after you confirm). The seat is released and the drop appears in your Log.

**Log** — your own approvals (*Enrollment Approvals*) and drops (*Drop History*), with who did it and when.

## 3. Teacher guide

**Dashboard** — the students enrolled in your subjects. To drop one, type a **Reason** and select **Drop Student**, then confirm.

**Academic Terms**

1. Open **Academic Terms** → create a term: academic year, semester, start and end dates, and *active*.
2. Edit or delete a term. A term already assigned to subjects cannot be deleted. Year + semester must be unique and the end date cannot precede the start date.
3. Students can enroll in a subject only while its term is **active** and today is inside the term's dates.

**Subjects** (Subject Management)

1. Select the create option on **Subjects** and enter code (unique), name, units, capacity, schedule day, start and end time, term, active flag, and description.
2. Use **Edit** or **Delete** on subjects you own. You only see and manage your own subjects.
3. Search by code, name, or description and filter by term.
4. Prerequisites are set up in the seed data; there is no screen to edit them yet.

**Pending requests**

1. Open **Pending requests** to see requests for your subjects, with student and subject.
2. Select **Approve** (becomes *enrolled*) or **Reject**. Approval re-checks capacity, prerequisites, schedule, term, and active status, so a request that has become invalid is refused with a message.

**Log** — approvals and drops for your subjects, including the actor and the student's course.

**Reports**

1. Open **Reports**. Optionally pick a **from** and **to** date (inclusive; "to" cannot be earlier than "from") and select **Apply Date Filter**.
2. **Enrollment Per Subject** — enrolled students against capacity for each of your subjects (enrolled records filtered by enrollment date).
3. **Drops by Date Range** — drops with student, course, subject, who dropped, their role, and the reason.
4. Select **Print Reports** for the printable view (controls are hidden when printing).

## 4. Status reference

| Status | Meaning | Next steps |
|---|---|---|
| Pending | Requested, waiting for the teacher | Teacher approves/rejects; student cancels |
| Enrolled | Approved; the student holds a seat | Student or the owning teacher drops |
| Rejected | Refused by the teacher | Final |
| Dropped | Removed from the subject; seat released | Final (a new request may be made) |

## 5. Troubleshooting

| Problem | Likely cause |
|---|---|
| "Forbidden" (403) | Your role cannot use that page (e.g. a student opening Reports) or the subject belongs to another teacher. |
| Cannot log in | Wrong credentials, too many attempts, or the account was deactivated. |
| Cannot request a subject | See the message shown; common causes are a full subject, missing prerequisite, schedule overlap, or a closed/future term. |
| Styles missing | Run `npm run build`, then reload. |
