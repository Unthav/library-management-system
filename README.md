# Library Management System

A simple PHP + MySQL library management system. Users can sign up, search
the catalog, borrow and return books, and view their borrowing history.
Admins can manage the book catalog, view registered users, and review all
borrow/return records.

## Tech stack

- PHP (mysqli extension)
- MySQL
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

