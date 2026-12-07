-- Library Book Inventory - database export (structure + sample data)
-- Import via phpMyAdmin > Import.

CREATE DATABASE IF NOT EXISTS library_inventory
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_inventory;

DROP TABLE IF EXISTS books;

CREATE TABLE books (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title            VARCHAR(150) NOT NULL,
    author           VARCHAR(100) NOT NULL,
    isbn             VARCHAR(13)  NOT NULL,
    category         VARCHAR(50)  NOT NULL,
    publication_year SMALLINT UNSIGNED NOT NULL,
    copies           INT UNSIGNED NOT NULL DEFAULT 1,
    status           ENUM('Available','Borrowed','Reserved') NOT NULL DEFAULT 'Available',
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_books_isbn (isbn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO books (title, author, isbn, category, publication_year, copies, status) VALUES
('Noli Me Tangere', 'Jose Rizal', '9789715504539', 'Fiction', 1887, 5, 'Available'),
('El Filibusterismo', 'Jose Rizal', '9789715504546', 'Fiction', 1891, 3, 'Borrowed'),
('Clean Code', 'Robert C. Martin', '9780132350884', 'Technology', 2008, 4, 'Available'),
('Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 'Technology', 2022, 2, 'Reserved'),
('A Brief History of Time', 'Stephen Hawking', '9780553380163', 'Science', 1988, 3, 'Available');
