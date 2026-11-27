Applied the existing pending schema migration to the configured MySQL development database.
This adds the missing `users.course` column required by account registration, along with the remaining Phase 1 enrollment schema.
Verified the active `users` table now contains both `course` and `is_active`.
No controller workaround or schema migration code change was needed.
