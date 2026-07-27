# Library Management System

A simple PHP + MySQL library management system. Users can sign up, search
the catalog, borrow and return books, and view their borrowing history.
Admins can manage the book catalog, view registered users, and review all
borrow/return records.

## Tech stack

- PHP (mysqli extension)
- MySQL / MariaDB
- Bootstrap 5 (via CDN) for styling

## Project structure

```
library_system/
├── admin/                # Admin-only pages (auth required)
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── add_book.php
│   ├── books.php
│   ├── delete_book.php
│   ├── records.php
│   └── users.php
├── config/
│   └── db.php            # DB connection (reads credentials from env vars)
├── database/
│   └── library.sql       # Schema + default admin seed
├── includes/
│   ├── auth.php          # require_login() / require_admin() guards
│   └── functions.php     # e() output-escaping helper
├── css/
│   └── style.css
├── index.php              # Public landing page
├── login.php / signup.php # User auth
├── dashboard.php           # User dashboard
├── search.php              # Public book search
├── borrow.php / return.php / return_process.php
├── history.php
├── feedback.php
├── about.php / contact.php
└── logout.php
```

## Setup

1. **Create the database.**

   ```bash
   mysql -u root -p < database/library.sql
   ```

   This creates the `library_db` database, all tables, and a default
   admin account (see below).

2. **Configure the database connection.**

   `config/db.php` reads its settings from environment variables, with
   local-dev defaults matching a typical XAMPP/MAMP setup
   (`127.0.0.1`, user `root`, empty password, port `3307`):

   | Variable  | Default       |
   |-----------|---------------|
   | `DB_HOST` | `127.0.0.1`   |
   | `DB_USER` | `root`        |
   | `DB_PASS` | *(empty)*     |
   | `DB_NAME` | `library_db`  |
   | `DB_PORT` | `3307`        |

   Set these in your web server's environment (Apache `SetEnv`, an
   `.env`-loading mechanism, etc.) rather than editing `db.php` directly,
   so real credentials never end up committed to source control.

3. **Serve the app** with PHP/Apache (e.g. place the folder in your
   `htdocs`/`www` directory, or run `php -S localhost:8000` from inside
   the project folder for quick local testing).

4. **Log in as admin** at `admin/login.php`:

   - Username: `admin`
   - Password: `admin123`

   **Change this password immediately** — update the `admin` table with
   a new hash generated via PHP's `password_hash($pw, PASSWORD_DEFAULT)`.

## Notes on this revision

This codebase had a number of issues typical of an early-stage student/demo
project. The following were fixed:

**Security**
- Replaced all raw string-interpolated SQL with parameterized/prepared
  statements (login, signup, search, borrow, return, admin CRUD) to close
  SQL injection holes.
- Added missing admin-session checks — `add_book.php`, `books.php`,
  `delete_book.php`, `records.php`, and `users.php` previously had **no**
  authentication check at all, meaning anyone could add/delete catalog
  books or view all registered users.
- Fixed `return_process.php`, which had no login check and no ownership
  check, so any visitor could mark **any** user's borrow record as
  returned just by guessing an id (IDOR). It now requires login and
  verifies the record belongs to the current user.
- Admin login previously compared the submitted password to the stored
  value in plain SQL text; it now uses `password_verify()` against a
  bcrypt hash, consistent with how user passwords are handled.
- All dynamic values echoed into HTML are now passed through an `e()`
  escaping helper to prevent stored/reflected XSS.
- `mysqli_report(MYSQLI_REPORT_ERROR)` is enabled and raw DB errors are
  logged server-side instead of being shown to visitors.
- Added `.htaccess` files denying direct web access to `config/` and
  `database/`.
- Login no longer reveals whether a username exists (same message for
  "not found" and "wrong password"); sessions are regenerated on login
  to reduce session fixation risk.

**Correctness**
- The two SQL schema files disagreed with each other and with the
  actual queries in the app (`borrow_records` defined a `book_id`
  column, but every page queried `isbn`). Consolidated into a single
  `database/library.sql` with `isbn` as the actual foreign key, matching
  the application code.
- Borrowing now runs inside a transaction with a row lock, so two
  simultaneous borrow requests can't both succeed when only one copy of
  a book remains.
- Removed `admin/record.php`, an unlinked, broken duplicate of
  `records.php` that joined on the non-existent `book_id` column.
- Removed `hash.php` and `test.php` — one-off dev/debug scripts that
  shouldn't ship in the app itself.
- `about.php` and `contact.php` were bare HTML fragments (no
  `<html>`/`<head>`); they're now complete pages, and are linked from
  the homepage nav along with Search.
- Fixed `logout.php`, which redirected to a hardcoded absolute path
  (`/library_system/login.php`) that would break if deployed under a
  different path.
- Signup now validates input (required fields, minimum password length,
  valid email format) and shows a friendly message on duplicate
  username/email instead of failing silently.

## Known limitations / possible next steps

- No CSRF tokens on forms — fine for a single-admin demo, but worth
  adding (`hidden_field` + session token check) before any real deployment.
- No rate limiting on login attempts.
- No password reset flow.
- `css/style.css` (a fixed-nav layout) isn't currently used by any page —
  every page uses Bootstrap directly. Either wire it in or remove it.
