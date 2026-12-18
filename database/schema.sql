-- ============================================================
-- Book Personality Match - database schema (MySQL / MariaDB)
-- Import this file first, then database/seed.sql
-- (phpMyAdmin -> Import, or: mysql -u root < database/schema.sql)
-- WARNING: re-importing drops and recreates all tables.
-- ============================================================

CREATE DATABASE IF NOT EXISTS book_match CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_match;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reviews, user_traits, user_tropes, user_genres, book_traits, book_tropes, book_genres, traits, tropes, genres, books, users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- Core entities ----------

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE genres (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  UNIQUE (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tropes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  UNIQUE (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- "Personality" dimensions. Each one is a 1..5 scale between two poles.
CREATE TABLE traits (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(60) NOT NULL,
  question VARCHAR(255) NOT NULL,
  low_label VARCHAR(60) NOT NULL,
  high_label VARCHAR(60) NOT NULL,
  UNIQUE (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  publication_year SMALLINT UNSIGNED NULL,
  pages SMALLINT UNSIGNED NULL,
  cover_color CHAR(7) NOT NULL DEFAULT '#8e3b46',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (title, author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Book classification (many-to-many) ----------

CREATE TABLE book_genres (
  book_id INT UNSIGNED NOT NULL,
  genre_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, genre_id),
  FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE,
  FOREIGN KEY (genre_id) REFERENCES genres (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE book_tropes (
  book_id INT UNSIGNED NOT NULL,
  trope_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, trope_id),
  FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE,
  FOREIGN KEY (trope_id) REFERENCES tropes (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE book_traits (
  book_id INT UNSIGNED NOT NULL,
  trait_id INT UNSIGNED NOT NULL,
  value TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, trait_id),
  CHECK (value BETWEEN 1 AND 5),
  FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE,
  FOREIGN KEY (trait_id) REFERENCES traits (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Reader profile (quiz answers) ----------

CREATE TABLE user_genres (
  user_id INT UNSIGNED NOT NULL,
  genre_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, genre_id),
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  FOREIGN KEY (genre_id) REFERENCES genres (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_tropes (
  user_id INT UNSIGNED NOT NULL,
  trope_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, trope_id),
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  FOREIGN KEY (trope_id) REFERENCES tropes (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_traits (
  user_id INT UNSIGNED NOT NULL,
  trait_id INT UNSIGNED NOT NULL,
  value TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, trait_id),
  CHECK (value BETWEEN 1 AND 5),
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  FOREIGN KEY (trait_id) REFERENCES traits (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Reviews / ratings ----------

CREATE TABLE reviews (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (user_id, book_id),
  CHECK (rating BETWEEN 1 AND 5),
  FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_books_title ON books (title);
CREATE INDEX idx_books_author ON books (author);
