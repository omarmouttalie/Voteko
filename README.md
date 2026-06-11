# Voteko

Voteko is a beginner-friendly Hackathon Evaluation Management Platform built only with HTML, CSS, JavaScript, PHP, and MySQL.

For the complete architecture, database model, role workflows, scoring lifecycle, route reference, and maintenance guidance, see [PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md).

## Features

- Public homepage with bento SaaS design
- Login system with PHP sessions and `password_hash()` / `password_verify()`
- Admin dashboard for team/project CRUD
- Project image upload and demo links
- Committee Phase 1 evaluation out of 45 points
- Recruiter Phase 2 evaluation out of 55 points
- JavaScript and PHP validation for complete score forms
- Automatic final leaderboard out of 100 points
- Dark mode and EN/FR language switcher UI with `localStorage`

## Setup

1. Start Apache and MySQL with XAMPP, WAMP, or a similar PHP/MySQL stack.
2. Create the database by importing `database.sql` in phpMyAdmin.
3. Update `config/db.php` if your MySQL username or password is different.
4. Open the project through your local PHP server, for example:

```bash
php -S localhost:8000
```

5. Visit `http://localhost:8000/index.php`.

## Demo Accounts

All demo accounts use the password `password123`.

- Admin: `admin@voteko.local`
- Committee: `committee@voteko.local`
- Recruiter: `recruiter@voteko.local`

## Main Structure

- `index.php` public homepage
- `login.php` and `logout.php` authentication
- `leaderboard.php` public ranking
- `admin/` project management and evaluation audit
- `committee/` Phase 1 dashboard and evaluation form
- `recruiter/` Phase 2 dashboard and evaluation form
- `includes/` shared layout, sidebar, auth, and helper functions
- `css/style.css` converted vanilla CSS design system
- `js/main.js` vanilla JavaScript interactions
- `uploads/` project image uploads
