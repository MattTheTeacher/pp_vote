# PP Vote (PHP MVC) — Lesson 12: Refactor & Tidy Architecture

This code pack continues the PP Vote MVC series.

## What Lesson 12 Adds (Refactor Only)
- Routing table (routes array) replacing the switch router
- Central dispatcher calling the correct controller method
- No behaviour change: CRUD + Auth + protected routes still work
- Tidier structure for easier future lessons

## Progress (last 4 lessons)
- Lesson 9: Update Flow (Edit + POST + UPDATE)
- Lesson 10: Delete Flow (Confirm + POST + DELETE)
- Lesson 11: Simple Auth (Login + Session + Protect Routes)
- Lesson 12: Refactor & Tidy Architecture

## Quick Start (XAMPP)
1. Copy `pp_vote` into: `C:\xampp\htdocs\`
2. Start Apache + MySQL (XAMPP Control Panel)
3. Create the database & tables:
   - open phpMyAdmin
   - run: `database/PP_VOTE_SETUP.sql`
4. Visit: `http://localhost/pp_vote/public`

## Notes
- No new SQL is required for Lesson 12.
- - If your Lesson 11 login is not working, fix it before refactoring.

