PROJECT TITLE : Library Book Inventory
COURSE        : CCS112 - Application Development and Emerging Technologies
ACTIVITY      : Prelim Laboratory 1 (CREATE and READ)
DOMAIN        : Library Book Inventory
DATABASE NAME : library_inventory   (table: books)
TECHNOLOGIES  : PHP (PDO), MySQL, HTML5, custom CSS3

FEATURES
- CREATE: add-book form with server-side validation and prepared INSERT
- READ  : responsive table (cards on mobile), empty-state message, escaped output

TABLE: books
id (PK, AUTO_INCREMENT), title, author, isbn (unique), category,
publication_year, copies, status, created_at (timestamp)

SETUP INSTRUCTIONS (XAMPP)
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Copy the project folder "library-inventory" to C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Click Import, choose database/library_inventory.sql, then click Import.
   (This creates the library_inventory database, the books table, and 5 sample records.)
5. If your MySQL root user has a password, update it in db.php.

RUNNING THE APPLICATION
- Book records page : http://localhost/library-inventory/index.php
- Add book form     : http://localhost/library-inventory/create.php

VALIDATION RULES
- Title: required, max 150 characters
- Author: required, max 100 characters, letters and basic punctuation only
- ISBN: required, 10 or 13 characters (hyphens allowed), must be unique
- Category / Status: must be one of the dropdown options
- Publication year: whole number, 1000 up to the current year
- Copies: whole number, 1 to 1000

FILE STRUCTURE
index.php                    READ: list of saved books
create.php                   CREATE: form, validation, insertion
db.php                       PDO database connection
assets/css/style.css         styling and responsive layout
database/library_inventory.sql   database structure and sample data

SCOPE NOTE
Only CREATE and READ are implemented. UPDATE and DELETE are for the next laboratory.
