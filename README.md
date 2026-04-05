# ShelfTrack Library Portal

ShelfTrack Library Portal is a lightweight PHP and MySQL web application for managing a small library catalog. It provides a clear workflow for signing in, browsing the collection, adding new titles, searching by catalog code, and updating book records through a simple interface.

## Features

* Secure login with hashed passwords
* Dashboard with quick access to main actions
* Add new books to the catalog
* Browse all books in a structured table
* Search books by catalog code
* View detailed information for a single record
* Edit existing catalog entries
* Session-based access control for protected pages

## Tech Stack

* PHP 8+
* MySQL / MariaDB
* HTML5 + CSS3
* mysqli with prepared statements

## Project Structure

```text
shelftrack-library-portal/
├── assets/
│   └── css/
│       └── styles.css
├── books/
│   ├── create.php
│   ├── edit.php
│   ├── list.php
│   ├── search.php
│   ├── show.php
│   ├── store.php
│   └── update.php
├── config/
│   └── database.php
├── database/
│   └── shelftrack\_portal.sql
├── includes/
│   ├── auth.php
│   ├── helpers.php
│   └── layout.php
├── authenticate.php
├── dashboard.php
├── index.php
├── logout.php
└── README.md
```

## Getting Started

1. Place the project inside your local web server directory.
2. Create the database by importing `database/shelftrack\_portal.sql` into MySQL or MariaDB.
3. Open `config/database.php` and confirm the connection settings match your local environment.
4. Start Apache and MySQL.
5. Open the project in the browser.

## Demo Credentials

Use one of the seeded accounts after importing the SQL file:

* **Username:** `librarian`  
**Password:** `Library@123`
* **Username:** `catalogadmin`  
**Password:** `Catalog@123`

## Main Workflow

1. Sign in from the login page.
2. Open the dashboard.
3. Add books to the catalog or browse existing entries.
4. Search a book by its catalog code.
5. Open the detail page and update any record when needed.

