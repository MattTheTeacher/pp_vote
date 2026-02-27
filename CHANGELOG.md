# Changelog — PP Vote MVC Series

## Lesson 11 — Simple Auth (Login Session + Protect Routes)
- Added `users` table + `User` model
- Added `AuthController` and login/logout routes
- Added `require_login()` guard for write routes (create/update/delete)
- Updated navigation to show Login/Logout and signed-in user
- Updated Home page progress list to show the last 4 lessons (8–11)

## Lesson 10 — Delete Flow
- Confirmation screen + POST delete + redirect with success message

## Lesson 12 – Refactor & Tidy Architecture
- Replaced switch router with routes array + dispatcher in public/index.php
- No functional changes intended (CRUD + Auth + guards preserved)
