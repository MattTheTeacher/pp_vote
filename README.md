# PP Vote (PHP MVC) — Lesson 11: Simple Auth

This code pack continues the PP Vote MVC series.

## What Lesson 11 Adds
- Login form (email + password)
- Sessions (store logged-in user)
- Protected routes for write actions:
  - Create / Store
  - Edit / Update
  - Delete / Destroy
- Logout link
- Teacher-only seed route to create a demo admin user

## Quick Start (XAMPP)
1. Copy `pp_vote` into: `C:\xampp\htdocs\`
2. Start Apache + MySQL (XAMPP Control Panel)
3. Create the database & tables:
   - open phpMyAdmin
   - run: `database/PP_VOTE_SETUP.sql`
4. Visit: `http://localhost/pp_vote/public`

## Create the demo admin (run once)
Open:
- `http://localhost/pp_vote/public/index.php?page=seed-admin&key=SEED`

Then login:
- Email: `admin@ppvote.test`
- Password: `Password123!`

## Notes
- The project uses `created_at` (not `submitted_at`) to match the earlier lessons.
- This is **simple auth** for learning purposes (no roles, no registration form, no CSRF token yet).
