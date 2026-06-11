# Voteko Project Documentation

## 1. Project Overview

Voteko is a role-based hackathon evaluation platform built with plain PHP, MySQL, HTML, CSS, and JavaScript. It manages projects, evaluator accounts, two independent judging phases, score validation, evaluation auditing, and a public leaderboard.

The system is intentionally implemented without a PHP framework. Each PHP page acts as both a request controller and a rendered view, while shared behavior lives in `includes/`, `css/style.css`, and `js/main.js`.

### Primary goals

- Give administrators one place to manage projects and evaluator accounts.
- Separate committee and recruiter/trainer scoring responsibilities.
- Require every scoring criterion before an evaluation is saved.
- Calculate phase totals consistently on the server.
- Combine phase averages into a public score out of 100.
- Provide responsive, bilingual, light/dark interfaces.

### Technology stack

| Layer | Technology |
|---|---|
| Server | PHP 8+ |
| Database | MySQL through PDO |
| Client | HTML5, CSS3, vanilla JavaScript |
| Local runtime | XAMPP/Apache and MySQL |
| Authentication | PHP sessions and password hashes |
| Assets | SVG logo/illustration and uploaded project images |

No package manager, build step, JavaScript framework, PHP framework, or external UI library is required.

## 2. High-Level Architecture

Voteko follows a simple page-controller architecture:

```text
Browser request
    |
    v
PHP page controller
    |
    +--> includes/auth_check.php
    |       +--> starts session
    |       +--> loads config/db.php
    |       +--> checks role
    |       +--> provides validation/helpers
    |
    +--> executes PDO query or mutation
    |
    +--> includes/header.php
    +--> renders page-specific HTML
    +--> includes/sidebar.php or footer.php
    |
    v
HTML + css/style.css + js/main.js
```

There is no central router. URLs map directly to PHP files. There is also no separate model or service layer; SQL and request processing live in each relevant page.

## 3. Directory Structure

```text
voteko/
|-- admin/
|   |-- projects.php
|   |-- add_team.php
|   |-- edit_team.php
|   |-- delete_team.php
|   |-- evaluations.php
|   |-- users.php
|   |-- add_user.php
|   |-- edit_user.php
|   `-- delete_user.php
|-- assets/
|   |-- evaluate.svg
|   `-- voteko_logo.svg
|-- committee/
|   |-- dashboard.php
|   `-- evaluate.php
|-- config/
|   `-- db.php
|-- css/
|   `-- style.css
|-- includes/
|   |-- auth_check.php
|   |-- footer.php
|   |-- header.php
|   `-- sidebar.php
|-- js/
|   `-- main.js
|-- recruiter/
|   |-- dashboard.php
|   `-- evaluate.php
|-- uploads/
|-- database.sql
|-- index.php
|-- leaderboard.php
|-- login.php
|-- logout.php
|-- README.md
`-- PROJECT_DOCUMENTATION.md
```

## 4. Roles and Permissions

The `users.role` column supports three roles:

| Role | Main page | Permissions |
|---|---|---|
| Admin | `admin/projects.php` | Manage teams/projects, manage evaluator users, audit evaluations, view leaderboard |
| Committee | `committee/dashboard.php` | Submit or edit Phase 1 scores and view leaderboard |
| Recruiter | `recruiter/dashboard.php` | Submit or edit Phase 2 scores and view leaderboard |

The interface sometimes describes recruiters as trainers. Internally, the database and authorization role remain `recruiter`.

### Role enforcement

Protected pages call:

```php
require_role('admin', '../');
require_role('committee', '../');
require_role('recruiter', '../');
```

`require_role()` first requires a logged-in session. If the role is wrong, the user is redirected to their own role homepage rather than being shown the requested page.

### Role home mapping

`role_home()` maps roles to:

- Admin: `admin/projects.php`
- Committee: `committee/dashboard.php`
- Recruiter: `recruiter/dashboard.php`

## 5. Public Application Workflow

### Homepage: `index.php`

The homepage presents the platform, its workflow, audiences, and evaluation benefits. Its main navigation sections are:

- `#home`
- `#features`
- `#how-it-works`

JavaScript observes scrolling and applies the active header state to the section currently in view. Clicking a section link uses smooth scrolling and compensates for the sticky header.

The homepage also uses:

- `assets/voteko_logo.svg` for branding.
- `assets/evaluate.svg` for the evaluation workflow illustration.
- Responsive public navigation.
- Login or role-home call-to-action depending on session state.

### Public leaderboard: `leaderboard.php`

The leaderboard is available without authentication. It:

1. Loads every team.
2. Calculates the average committee total for each team.
3. Calculates the average recruiter total for each team.
4. Adds both phase averages.
5. Sorts by final score descending.
6. Uses team creation order as a tie breaker.

Formula:

```text
committee phase score = AVG(committee_scores.total_score)
recruiter phase score = AVG(recruiter_scores.total_score)
final score = committee phase score + recruiter phase score
```

Missing phase scores are converted to zero with `COALESCE`.

Maximum score:

```text
45 committee points + 55 recruiter points = 100 points
```

## 6. Authentication Workflow

### Login: `login.php`

1. If a session already exists, the user is redirected to their role homepage.
2. Email and password are read from the POST body.
3. The user is selected by email using a prepared statement.
4. `password_verify()` checks the submitted password.
5. A minimal user record is stored in `$_SESSION['user']`:
   - `id`
   - `name`
   - `email`
   - `role`
6. The user is redirected through `role_home()`.

Passwords are stored using PHP password hashes, not plain text.

### Logout: `logout.php`

Logout clears the session array, destroys the PHP session, and redirects to `index.php`.

### Shared authentication helpers

`includes/auth_check.php` provides:

- `current_user()`
- `is_logged_in()`
- `role_home()`
- `require_login()`
- `require_role()`
- `redirect()`

It also starts the session and loads the PDO database connection for every page that includes it.

## 7. Admin Workflow

The admin sidebar contains:

- Projects / Teams
- Evaluations
- Leaderboard
- Users

There is no separate admin dashboard. Projects / Teams is the admin homepage.

### 7.1 Projects and teams: `admin/projects.php`

This page displays:

- Number of registered teams.
- Total platform users.
- Number of saved committee and recruiter evaluations.
- Project details and image.
- Team name.
- Combined score out of 100.
- Demo link.
- Edit and delete actions.

The score shown here uses the same phase-average formula as the public leaderboard.

Client-side search filters table rows by their visible text.

### 7.2 Add team: `admin/add_team.php`

Required fields:

- Team name
- Project name
- Description

Optional fields:

- Project image
- Demo link

The demo URL is normalized by adding `https://` when no HTTP scheme is present. PHP then validates it as a URL.

After successful insertion, the user is redirected to `projects.php`.

### 7.3 Edit team: `admin/edit_team.php`

The edit page:

- Loads a team by numeric `id`.
- Redirects if the team does not exist.
- Updates text fields and demo link.
- Keeps the current image when no replacement is uploaded.
- Replaces the stored image path when a new image is uploaded.
- Does not modify existing evaluations.

### 7.4 Delete team: `admin/delete_team.php`

Team deletion is submitted by POST. Deleting a team also deletes its committee and recruiter scores because both score tables use foreign keys with `ON DELETE CASCADE`.

### 7.5 Image upload behavior

`handle_project_image_upload()`:

- Allows JPG, JPEG, PNG, GIF, and WEBP filename extensions.
- Rejects files larger than 3 MB.
- Creates `uploads/` when needed.
- Generates a unique filename using `uniqid()`.
- Stores the relative path in the database.

When editing, the existing image path is retained if no new file is selected.

### 7.6 Evaluation audit: `admin/evaluations.php`

This page shows two audit tables:

- Committee Phase 1 evaluations out of 45.
- Recruiter Phase 2 evaluations out of 55.

Each row contains:

- Team
- Project
- Evaluator name
- Saved total score

This page displays individual evaluator records, while the leaderboard displays averages.

### 7.7 User management: `admin/users.php`

The admin can:

- List all accounts.
- Search users.
- Add committee or recruiter users.
- Edit committee or recruiter users.
- Change evaluator roles.
- Reset evaluator passwords.
- Delete evaluator users.

The admin account is displayed as `Credentials locked` and has no edit or delete controls.

### 7.8 Add user: `admin/add_user.php`

Validation includes:

- Required name.
- Valid email address.
- Unique email.
- Role restricted to `committee` or `recruiter`.
- Minimum password length of eight characters.
- Matching password confirmation.

The role form never offers `admin`, and server-side validation rejects any other role.

### 7.9 Edit user: `admin/edit_user.php`

The route redirects to `users.php` if:

- The user does not exist.
- The selected user has the admin role.

For evaluator accounts, the admin can update:

- Name
- Email
- Committee/recruiter role
- Password, when a new password is supplied

Leaving the password blank preserves the current hash.

The SQL update also includes `role <> "admin"` as a second protection against forged requests.

### 7.10 Delete user: `admin/delete_user.php`

Deletion:

- Accepts POST only.
- Uses `DELETE ... WHERE id = ? AND role <> 'admin'`.
- Cannot delete an admin account, even through a forged form request.
- Cascades and deletes scores created by that evaluator.

## 8. Committee Workflow

### 8.1 Committee dashboard: `committee/dashboard.php`

The page loads every team and joins:

- The current committee user's own saved score.
- The average recruiter score for the team.

It displays:

- Assigned team count.
- Evaluated count for the current user.
- Remaining count.
- Searchable project cards.
- Pending or saved state.
- Current user's Phase 1 total.
- Average recruiter score.

Project images start desaturated and transition to full color with a slight zoom when the card is hovered or keyboard-focused.

### 8.2 Committee evaluation: `committee/evaluate.php`

Phase 1 criteria:

| Criterion | Maximum |
|---|---:|
| Innovation | 10 |
| Functionalities | 10 |
| Technical Quality | 5 |
| UX/UI | 5 |
| Question Responses | 5 |
| Teamwork | 5 |
| Documentation | 5 |
| **Total** | **45** |

The page loads an existing score for the current evaluator and team. If one exists, submitting updates it. Otherwise, submitting inserts a new row.

The unique database key `(team_id, evaluator_id)` guarantees one committee evaluation per evaluator per team.

## 9. Recruiter/Trainer Workflow

### 9.1 Recruiter dashboard: `recruiter/dashboard.php`

The page loads every team and joins:

- The current recruiter user's own saved score.
- The average committee score for the team.

It displays assigned, evaluated, and remaining counts plus searchable project cards.

### 9.2 Recruiter evaluation: `recruiter/evaluate.php`

Phase 2 criteria:

| Criterion | Maximum |
|---|---:|
| Innovation | 10 |
| Functionalities | 10 |
| Technical Quality | 10 |
| UX/UI | 10 |
| Presentation Quality | 10 |
| Presentation Duration | 3 |
| Documentation | 2 |
| **Total** | **55** |

As in Phase 1, the page inserts a first evaluation or updates the current evaluator's existing record.

The unique database key `(team_id, evaluator_id)` guarantees one recruiter evaluation per evaluator per team.

## 10. Score Completion and Validation

The scoring interface uses range sliders with increments of `0.5`.

### Why a hidden completion flag exists

A slider visually starts at zero. Zero is also a valid intentional score. The application therefore cannot use the numeric value alone to decide whether a criterion was reviewed.

Each slider has a hidden field:

```text
score_completed[criterion] = 0 or 1
```

- Untouched slider: completion flag remains `0`.
- Slider moved by the evaluator, including intentionally selecting zero: flag becomes `1`.
- Existing saved evaluation: all criteria are considered complete.

### Client-side validation

`initScoreForms()` in `js/main.js`:

1. Initializes each slider's progress fill and displayed value.
2. Updates the running total.
3. Marks a criterion complete when its slider receives input.
4. Checks every criterion on submit.
5. Adds a red error state to missing or invalid criteria.
6. Shows a combined error list.
7. Focuses and scrolls to the first invalid criterion.

Client validation improves usability but is not trusted as the final authority.

### Server-side validation

`validate_scores()` in `includes/auth_check.php` independently checks:

- Completion flag equals `1`.
- Value is present.
- Value is numeric.
- Value is between zero and the criterion maximum.

It returns:

```php
[
    'valid' => bool,
    'errors' => [...],
    'field_errors' => [...],
    'scores' => [...],
    'total' => float,
]
```

The database INSERT or UPDATE only runs when `valid` is true. Incomplete submissions therefore do not alter saved scores.

## 11. Database Model

### Entity relationship overview

```mermaid
erDiagram
    USERS ||--o{ COMMITTEE_SCORES : submits
    USERS ||--o{ RECRUITER_SCORES : submits
    TEAMS ||--o{ COMMITTEE_SCORES : receives
    TEAMS ||--o{ RECRUITER_SCORES : receives

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role
        timestamp created_at
    }

    TEAMS {
        int id PK
        varchar team_name
        varchar project_name
        text description
        varchar image
        varchar demo_link
        timestamp created_at
    }

    COMMITTEE_SCORES {
        int id PK
        int team_id FK
        int evaluator_id FK
        decimal criteria
        decimal total_score
        timestamp created_at
    }

    RECRUITER_SCORES {
        int id PK
        int team_id FK
        int evaluator_id FK
        decimal criteria
        decimal total_score
        timestamp created_at
    }
```

### `users`

- `email` is unique.
- `role` is limited to admin, committee, or recruiter.
- `password` stores a PHP password hash.

### `teams`

Stores one project submission and its team identity. A team record is the central parent for both score phases.

### `committee_scores`

- One row per committee evaluator and team.
- Maximum total is 45 by application rules.
- Deleting its team or evaluator deletes the score.

### `recruiter_scores`

- One row per recruiter evaluator and team.
- Maximum total is 55 by application rules.
- Deleting its team or evaluator deletes the score.

## 12. Shared PHP Components

### `config/db.php`

Creates a PDO connection with:

- UTF-8 MB4 character encoding.
- Exception-based PDO errors.
- Associative array fetch mode.

### `includes/auth_check.php`

Responsibilities:

- Session startup.
- Database loading.
- HTML escaping with `e()`.
- Redirects.
- Authentication and role authorization.
- Text trimming and URL normalization.
- Image upload handling.
- Score validation.
- Shared inline SVG icon generation.

### `includes/header.php`

Responsibilities:

- HTML document start and metadata.
- Versioned CSS and JavaScript URLs using file modification times.
- Public sticky navigation.
- Logo, language switcher, theme toggle, login/workspace action.
- Active public section links.

### `includes/sidebar.php`

Builds role-specific workspace navigation and displays:

- Role workspace name.
- Navigation links.
- EN/FR switcher.
- Current user identity.
- Logout link.

Active sidebar state is controlled by each page's `$activePage`.

### `includes/footer.php`

Closes public pages with shared footer content and markup.

## 13. JavaScript Responsibilities

All client behavior is in `js/main.js`.

### Theme

- Adds or removes the `.dark` class on the root element.
- Saves the selected theme in `localStorage`.
- Synchronizes all theme toggle buttons.

### Language switching

- Supports English and French.
- Saves the selection in `localStorage`.
- Translates text nodes and selected attributes.
- Uses a `MutationObserver` to translate content added later.
- Translates placeholders, labels, titles, confirmation prompts, and validation messages.

### Mobile navigation

- Opens and closes the public navigation.
- Closes the menu after a navigation link is selected.

### Scroll-aware public navigation

- Smoothly scrolls to homepage sections.
- Tracks the current scroll section.
- Toggles the active underline.
- Updates `aria-current`.
- Respects reduced-motion preferences.

### Table and card search

Search inputs use `data-table-search` to find matching `data-search-row` elements and hide nonmatching rows.

### Delete confirmation

Elements with `data-confirm` show a browser confirmation dialog before destructive forms continue.

### Score forms

Handles slider rendering, completion tracking, totals, inline errors, focus management, and client-side submit blocking.

## 14. CSS and Visual System

`css/style.css` is the only stylesheet. It defines:

- Light and dark color variables.
- Public header and section layouts.
- Buttons, badges, forms, alerts, and tables.
- Admin/evaluator application shell and sidebar.
- Team/project cards.
- Range slider scoring controls.
- Leaderboard layout.
- Responsive behavior at approximately 1080 px, 860 px, and 560 px.
- Reduced-motion handling for animated cards.

The visual identity uses:

- White/black surfaces.
- Cyan accent color.
- Montserrat/Inter-style typography stacks.
- Small-radius cards and controls.
- Grayscale-to-color project image hover effects.
- Animated navigation underline.

## 15. Complete End-to-End Workflow

```mermaid
flowchart TD
    A[Admin signs in] --> B[Create evaluator accounts]
    B --> C[Create team and project records]
    C --> D[Committee signs in]
    D --> E[Open a project]
    E --> F[Complete all Phase 1 sliders]
    F --> G{All criteria completed?}
    G -- No --> H[Show errors and do not save]
    G -- Yes --> I[Insert or update committee score]
    I --> J[Recruiter signs in]
    J --> K[Open a project]
    K --> L[Complete all Phase 2 sliders]
    L --> M{All criteria completed?}
    M -- No --> N[Show errors and do not save]
    M -- Yes --> O[Insert or update recruiter score]
    O --> P[Average each phase by team]
    P --> Q[Add Phase 1 and Phase 2 averages]
    Q --> R[Sort and display leaderboard]
    R --> S[Admin audits individual evaluations]
```

## 16. Route Reference

| Route | Access | Purpose |
|---|---|---|
| `index.php` | Public | Homepage |
| `leaderboard.php` | Public | Ranked combined scores |
| `login.php` | Public | Authentication |
| `logout.php` | Logged in | Destroy session |
| `admin/projects.php` | Admin | Projects/teams admin homepage |
| `admin/add_team.php` | Admin | Create project/team |
| `admin/edit_team.php?id=...` | Admin | Edit project/team |
| `admin/delete_team.php` | Admin | Delete project/team |
| `admin/evaluations.php` | Admin | Audit individual evaluations |
| `admin/users.php` | Admin | Manage accounts |
| `admin/add_user.php` | Admin | Create evaluator |
| `admin/edit_user.php?id=...` | Admin | Edit evaluator |
| `admin/delete_user.php` | Admin | Delete evaluator |
| `committee/dashboard.php` | Committee | Team selection and status |
| `committee/evaluate.php?team_id=...` | Committee | Phase 1 scoring |
| `recruiter/dashboard.php` | Recruiter | Team selection and status |
| `recruiter/evaluate.php?team_id=...` | Recruiter | Phase 2 scoring |

## 17. Data Integrity Rules

- Prepared statements are used for user-controlled SQL parameters.
- Output is escaped through `e()` before being placed in HTML.
- User emails are unique.
- A single evaluator cannot create duplicate scores for one team and phase.
- Team deletion cascades to both score tables.
- Evaluator deletion cascades to scores created by that evaluator.
- Admin accounts cannot be created through user management.
- Existing admin credentials cannot be edited or deleted through admin routes.
- Score totals are recalculated from validated criteria rather than accepted from the browser.
- An incomplete score form cannot be saved.

## 18. Setup and Operation

1. Start Apache and MySQL in XAMPP.
2. Import `database.sql` into MySQL.
3. Confirm the connection values in `config/db.php`.
4. Open:

```text
http://localhost/voteko/
```

Seed accounts all use `password123`:

- `admin@voteko.local`
- `committee@voteko.local`
- `recruiter@voteko.local`

## 19. Current Design Decisions

- The admin projects page replaces a redundant dashboard.
- The committee and recruiter dashboard names remain because they are the role entry pages.
- Recruiter and trainer refer to the same application role.
- Individual evaluator totals are stored; phase aggregates are calculated at query time.
- Zero is a valid score, so explicit interaction is tracked separately.
- Existing evaluations can be edited and overwrite the evaluator's previous row.
- Public rankings update automatically from current saved database values.

## 20. Known Limitations and Recommended Improvements

The current implementation is appropriate for a local or educational project, but production deployment should address the following.

### Security

- Move database credentials from `config/db.php` into environment variables.
- Add CSRF tokens to every POST form.
- Regenerate the PHP session ID after successful login.
- Add login rate limiting.
- Validate uploaded files by MIME content, not only filename extension.
- Store uploaded files outside the executable web root or block script execution in `uploads/`.
- Add stricter session cookie settings: secure, HTTP-only, and SameSite.
- Consider audit logs for account, project, and score changes.

### Data and files

- Delete replaced or orphaned image files from disk.
- Add database checks or application assertions for score maximums.
- Consider soft deletion if evaluation history must remain legally auditable.
- Add explicit assignment tables if evaluators should only score selected teams.

### Architecture

- Extract repeated committee/recruiter logic into shared services or templates.
- Centralize criteria definitions to avoid duplication between PHP pages and schema expectations.
- Introduce a router and controller/service separation if the application grows.
- Add reusable flash messages after redirects.
- Add pagination for large user, project, and evaluation tables.

### Testing

- Add automated tests for role authorization.
- Test score boundaries and explicit zero values.
- Test incomplete criterion rejection.
- Test duplicate user emails.
- Test admin-account protection.
- Test cascade deletion behavior.
- Add browser tests for language, dark mode, navigation, responsive layouts, and slider errors.

### Localization

- Move translations out of `main.js` into structured locale files.
- Ensure all new interface strings are added to both languages.
- Consider server-side localization for content shown before JavaScript executes.

## 21. Maintenance Checklist

When adding a new page:

1. Include `auth_check.php`.
2. Apply `require_role()` when protected.
3. Set `$basePath`, `$activePage`, and header options.
4. Use prepared SQL statements for user input.
5. Escape rendered values with `e()`.
6. Add English/French strings when visible text is introduced.
7. Add the route to the sidebar only when the role needs it.
8. Verify mobile layout and dark mode.

When changing score criteria:

1. Update the criteria array in the relevant evaluation page.
2. Update the corresponding database columns if the field set changes.
3. Confirm the maximum still matches 45 or 55, or update all displayed totals.
4. Update the admin audit and documentation.
5. Verify client and server validation.
6. Recheck leaderboard maximums and progress bars.

When changing roles:

1. Update the `users.role` enum.
2. Update `role_home()`.
3. Update `require_role()` usage and sidebar links.
4. Update user-management allowlists.
5. Add any new score table or workflow permissions.

## 22. Summary

Voteko's core workflow is:

```text
Admin manages evaluators and projects
    -> Committee submits complete Phase 1 evaluations
    -> Recruiter/trainer submits complete Phase 2 evaluations
    -> MySQL stores one score per evaluator, team, and phase
    -> SQL averages each phase
    -> Public leaderboard combines both averages out of 100
    -> Admin audits the individual saved records
```

The project is compact and readable, with strong server-side score validation and clear role separation. Its current structure is well suited to a classroom, prototype, or local hackathon deployment, while the hardening items above define the path toward a production-ready system.
