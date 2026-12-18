# Book Personality Match

A full-stack web application that recommends books based on a reader's personality. Users take a short quiz about their favorite genres, tropes and reading style, rate books they have already read, and the app calculates a match score for every book in the library.

## Tech Stack

| Layer | Technology |
|---|---|
| Front-end | HTML5, CSS3 (responsive, light/dark theme), vanilla JavaScript (no frameworks) |
| Back-end | PHP 7.4+ with PDO, sessions, CSRF protection |
| Database | MySQL / MariaDB (12 related tables, normalized) |

## Getting Started (XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `book-match` folder into `C:\xampp\htdocs\`.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import these files in order:
   1. `database/schema.sql` (creates the `book_match` database and all tables)
   2. `database/seed.sql` (sample data: 38 books, genres, tropes, demo users and reviews)
4. If your MySQL username or password is different from the XAMPP defaults, edit `config/config.php`.
5. Open **http://localhost/book-match/** in your browser.

On WAMP the steps are the same; the folder is `C:\wamp64\www\`.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@bookmatch.test` | `Admin@123` |
| Reader (quiz already completed) | `sara@example.com` | `Reader@123` |
| Reader | `omar@example.com` | `Reader@123` |

You can also create a new account from the Sign up page.

## Features

**For readers**
- Registration, login and logout; profile editing, password change and account deletion.
- A 4-step quiz: favorite genres, favorite tropes, five personality questions (pace, tone, world, depth, emotion) and ratings for books you have read.
- A "reader type" result (The Adventurer, The Detective, The Romantic, and more).
- Personalized recommendations with a match percentage, the reasons behind each pick, and a score breakdown. Results can be filtered by genre instantly.
- Book browsing with live search (AJAX), genre and trope filters, sorting and pagination.
- Full CRUD for reviews: write, edit and delete your own rating and comment.

**For administrators** (`/admin`)
- Dashboard with site statistics.
- Full CRUD for books (including genres, tropes and personality values), genres and tropes.
- User management (change role, delete) and review moderation.

## How the Recommendation Works

Each book receives a match score from 0 to 100:

| Signal | Weight | Meaning |
|---|---|---|
| Genres | 30% | How well the book's genres fit the reader's favorite genres |
| Tropes | 20% | How well the book's tropes fit the reader's favorite tropes |
| Personality | 35% | How close the book is to the reader's profile on five dimensions |
| Community | 15% | Average rating from other readers (smoothed so a single review does not dominate) |

The reader's own ratings refine the result: a book rated 4-5 stars boosts its genres and tropes and pulls the reader's profile slightly toward that book, while low ratings do the opposite. Books the reader has already rated are not recommended again. The logic lives in `includes/recommender.php`.

## Project Structure

```
book-match/
├── index.php, books.php, book.php, quiz.php, recommendations.php,
│   login.php, register.php, logout.php, profile.php   <- controllers (logic)
├── admin/            <- administrator pages
├── api/              <- JSON endpoint for live search
├── includes/         <- db, auth, helpers, validation, recommender
│   └── models/       <- database queries (users, books, reviews, taxonomy, preferences)
├── views/            <- HTML templates (presentation only)
├── assets/css, assets/js
├── config/config.php
└── database/schema.sql, seed.sql
```

Business logic (controllers and models) is kept separate from presentation (views).

## Database Tables

`users`, `books`, `genres`, `tropes`, `traits`, `book_genres`, `book_tropes`, `book_traits`, `user_genres`, `user_tropes`, `user_traits`, `reviews`

## Security

- All database queries use **prepared statements** (PDO).
- Passwords are hashed with `password_hash()` and verified with `password_verify()`.
- **CSRF** tokens on every form, and output escaping with `htmlspecialchars` to prevent XSS.
- `session_regenerate_id()` on login; session cookies are `HttpOnly` and `SameSite`.
- Input validation in the browser (JavaScript) **and** on the server (PHP).
- Protection against open redirects on the login page.

## Notes

- Before deploying to a public server, set `APP_DEBUG` to `false` in `config/config.php` and change the demo account passwords.
- The sample books and reviews are demo data and can be edited from the admin panel.
- Re-importing `schema.sql` drops and recreates all tables.
