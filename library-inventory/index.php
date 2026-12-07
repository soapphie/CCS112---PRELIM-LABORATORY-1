<?php
// index.php - READ: display saved books
session_start();
require __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// One-time flash message set by create.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$books = [];
$loadError = null;
try {
    $books = $pdo->query(
        'SELECT id, title, author, isbn, category, publication_year, copies, status, created_at
         FROM books
         ORDER BY created_at DESC, id DESC'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Select failed: ' . $ex->getMessage());
    $loadError = 'Unable to load book records. Make sure the "books" table exists.';
}

// Summary counts (by record and by number of copies)
$stats = [
    'total' => ['records' => 0, 'copies' => 0],
    'available' => ['records' => 0, 'copies' => 0],
    'borrowed' => ['records' => 0, 'copies' => 0],
    'reserved' => ['records' => 0, 'copies' => 0],
];
foreach ($books as $b) {
    $key = strtolower($b['status']);
    $stats['total']['records']++;
    $stats['total']['copies'] += (int) $b['copies'];
    if (isset($stats[$key])) {
        $stats[$key]['records']++;
        $stats[$key]['copies'] += (int) $b['copies'];
    }
}
$unavailableRecords = $stats['borrowed']['records'] + $stats['reserved']['records'];
$unavailableCopies = $stats['borrowed']['copies'] + $stats['reserved']['copies'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Records | Library Book Inventory</title>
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
                <a href="index.php" class="active">Book Records</a>
                <a href="create.php">Add Book</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-head">
            <h2 class="page-title">Book Records</h2>
            <a href="create.php" class="btn btn-primary">+ Add New Book</a>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($loadError): ?>
            <div class="alert alert-error" role="alert"><?= e($loadError) ?></div>
        <?php elseif (!$books): ?>
            <div class="card empty">No records found. <a href="create.php">Add the first book</a>.</div>
        <?php else: ?>
            <p class="muted">Total records: <strong><?= count($books) ?></strong></p>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Copies</th>
                            <th>Status</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td data-label="#"><?= (int) $book['id'] ?></td>
                                <td data-label="Title"><?= e($book['title']) ?></td>
                                <td data-label="Author"><?= e($book['author']) ?></td>
                                <td data-label="ISBN"><?= e($book['isbn']) ?></td>
                                <td data-label="Category"><?= e($book['category']) ?></td>
                                <td data-label="Year"><?= (int) $book['publication_year'] ?></td>
                                <td data-label="Copies"><?= (int) $book['copies'] ?></td>
                                <td data-label="Status">
                                    <span
                                        class="badge badge-<?= strtolower(e($book['status'])) ?>"><?= e($book['status']) ?></span>
                                </td>
                                <td data-label="Date Added"><?= e(date('M d, Y h:i A', strtotime($book['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
        <?php endif; ?>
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