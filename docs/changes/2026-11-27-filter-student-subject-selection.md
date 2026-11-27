Student subject browsing and details now include only active subjects assigned to a teacher.
Enrollment requests also reject subjects without a teacher owner.
Updated `SubjectController`, `SubjectPolicy`, and `ActiveSubjectRule`.
Added student visibility and enrollment-request regression tests.
This keeps legacy or unassigned subject records out of the student selection.
