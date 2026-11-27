Removed academic-term management pages, routes, model, and enrollment dependencies.
Student enrollment requests, capacity checks, schedule checks, and drops now work without a term.
Added a forward migration to remove `academic_terms` and `enrollments.academic_term_id`.
Updated seed data, tests, ERD, class diagram, and OOP mapping.
This removes the active-term setup that previously blocked enrollment.
