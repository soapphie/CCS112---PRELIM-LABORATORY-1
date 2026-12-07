<?php
// create.php - CREATE: add-book form, server-side validation, prepared INSERT
session_start();
require __DIR__ . '/db.php';

const CATEGORIES = ['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Reference', 'Education'];
const STATUSES = ['Available', 'Borrowed', 'Reserved'];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$old = [
    'title' => '',
    'author' => '',
    'isbn' => '',
    'category' => '',
    'publication_year' => '',
    'copies' => '1',
    'status' => 'Available',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $default) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    // Title
    if ($old['title'] === '') {
        $errors['title'] = 'Book title is required.';
    } elseif (mb_strlen($old['title']) > 150) {
        $errors['title'] = 'Book title must not exceed 150 characters.';
    }

    // Author
    if ($old['author'] === '') {
        $errors['author'] = 'Author is required.';
    } elseif (mb_strlen($old['author']) > 100) {
        $errors['author'] = 'Author must not exceed 100 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}\s.,'\-]+$/u", $old['author'])) {
        $errors['author'] = 'Author may only contain letters, spaces, and . , \' - characters.';
    }

    // ISBN (10 or 13 digits; hyphens/spaces allowed on input)
    $isbnDigits = preg_replace('/[\s\-]/', '', $old['isbn']);
    if ($old['isbn'] === '') {
        $errors['isbn'] = 'ISBN is required.';
    } elseif (!preg_match('/^(\d{13}|\d{9}[\dXx])$/', $isbnDigits)) {
        $errors['isbn'] = 'ISBN must be a valid 10- or 13-character code (digits only, last character of ISBN-10 may be X).';
    } else {
        $isbnDigits = strtoupper($isbnDigits);
    }

    // Category (dropdown whitelist)
    if ($old['category'] === '') {
        $errors['category'] = 'Please select a category.';
    } elseif (!in_array($old['category'], CATEGORIES, true)) {
        $errors['category'] = 'Invalid category selected.';
    }

    // Publication year
    $currentYear = (int) date('Y');
    if ($old['publication_year'] === '') {
        $errors['publication_year'] = 'Publication year is required.';
    } elseif (
        !ctype_digit($old['publication_year'])
        || (int) $old['publication_year'] < 1000
        || (int) $old['publication_year'] > $currentYear
    ) {
        $errors['publication_year'] = "Publication year must be a number between 1000 and $currentYear.";
    }

    // Copies
    if ($old['copies'] === '') {
        $errors['copies'] = 'Number of copies is required.';
    } elseif (!ctype_digit($old['copies']) || (int) $old['copies'] < 1 || (int) $old['copies'] > 1000) {
        $errors['copies'] = 'Copies must be a whole number from 1 to 1000.';
    }

    // Status (dropdown whitelist)
    if (!in_array($old['status'], STATUSES, true)) {
        $errors['status'] = 'Invalid status selected.';
    }

    // Duplicate ISBN check (prepared)
    if (!isset($errors['isbn'])) {
        $check = $pdo->prepare('SELECT COUNT(*) FROM books WHERE isbn = :isbn');
        $check->execute([':isbn' => $isbnDigits]);
        if ((int) $check->fetchColumn() > 0) {
            $errors['isbn'] = 'A book with this ISBN already exists in the inventory.';
        }
    }

    // Insert only when everything is valid
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category, publication_year, copies, status)
                 VALUES (:title, :author, :isbn, :category, :publication_year, :copies, :status)'
            );
            $stmt->execute([
                ':title' => $old['title'],
                ':author' => $old['author'],
                ':isbn' => $isbnDigits,
                ':category' => $old['category'],
                ':publication_year' => (int) $old['publication_year'],
                ':copies' => (int) $old['copies'],
                ':status' => $old['status'],
            ]);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Book "' . $old['title'] . '" was added successfully.'];
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log('Insert failed: ' . $ex->getMessage());
            $errors['general'] = 'The book could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Book | Library Book Inventory</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <h1 class="brand">Library Book Inventory</h1>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false"
                aria-controls="siteNav">
                <span></span><span></span><span></span>
            </button>
            <nav class="nav" id="siteNav">
                <a href="index.php">Book Records</a>
                <a href="create.php" class="active">Add Book</a>
            </nav>
        </div>
    </header>

    <main class="container form-page">
        <h2 class="page-title">Add a New Book</h2>
        <p class="muted">Fields marked <span class="req">*</span> are required.</p>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <strong>Please fix the following:</strong>
                <ul>
                    <?php foreach ($errors as $msg): ?>
                        <li><?= e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="create.php" class="card form" novalidate>
            <div class="form-group <?= isset($errors['title']) ? 'has-error' : '' ?>">
                <label for="title">Book Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" maxlength="150" value="<?= e($old['title']) ?>"
                    placeholder="e.g., Noli Me Tangere">
                <?php if (isset($errors['title'])): ?><small
                        class="field-error"><?= e($errors['title']) ?></small><?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['author']) ? 'has-error' : '' ?>">
                <label for="author">Author <span class="req">*</span></label>
                <input type="text" id="author" name="author" maxlength="100" value="<?= e($old['author']) ?>"
                    placeholder="e.g., Jose Rizal">
                <?php if (isset($errors['author'])): ?><small
                        class="field-error"><?= e($errors['author']) ?></small><?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group <?= isset($errors['isbn']) ? 'has-error' : '' ?>">
                    <label for="isbn">ISBN <span class="req">*</span></label>
                    <input type="text" id="isbn" name="isbn" maxlength="20" value="<?= e($old['isbn']) ?>"
                        placeholder="e.g., 978-0-13-468599-1">
                    <?php if (isset($errors['isbn'])): ?><small
                            class="field-error"><?= e($errors['isbn']) ?></small><?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['category']) ? 'has-error' : '' ?>">
                    <label for="category">Category <span class="req">*</span></label>
                    <select id="category" name="category">
                        <option value="">-- Select category --</option>
                        <?php foreach (CATEGORIES as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category'])): ?><small
                            class="field-error"><?= e($errors['category']) ?></small><?php endif; ?>
                </div>
            </div>

            <div class="form-row three">
                <div class="form-group <?= isset($errors['publication_year']) ? 'has-error' : '' ?>">
                    <label for="publication_year">Publication Year <span class="req">*</span></label>
                    <input type="number" id="publication_year" name="publication_year" min="1000"
                        max="<?= (int) date('Y') ?>" value="<?= e($old['publication_year']) ?>"
                        placeholder="e.g., 2018">
                    <?php if (isset($errors['publication_year'])): ?><small
                            class="field-error"><?= e($errors['publication_year']) ?></small><?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['copies']) ? 'has-error' : '' ?>">
                    <label for="copies">Copies <span class="req">*</span></label>
                    <input type="number" id="copies" name="copies" min="1" max="1000" value="<?= e($old['copies']) ?>">
                    <?php if (isset($errors['copies'])): ?><small
                            class="field-error"><?= e($errors['copies']) ?></small><?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['status']) ? 'has-error' : '' ?>">
                    <label for="status">Status <span class="req">*</span></label>
                    <select id="status" name="status">
                        <?php foreach (STATUSES as $st): ?>
                            <option value="<?= e($st) ?>" <?= $old['status'] === $st ? 'selected' : '' ?>><?= e($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['status'])): ?><small
                            class="field-error"><?= e($errors['status']) ?></small><?php endif; ?>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Save Book</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <div class="container">CCS112 Prelim Laboratory 1 &middot; Library Book Inventory</div>
    </footer>

    <script>
        (function () {
            var toggle = document.getElementById('navToggle');
            var nav = document.getElementById('siteNav');
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.classList.toggle('open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 700) {
                    nav.classList.remove('open');
                    toggle.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
</body>

</html>