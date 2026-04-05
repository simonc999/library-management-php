<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$book = null;

if ($id > 0) {
    $connection = databaseConnection();
    $statement = $connection->prepare(
        'SELECT item_id, title_name, author_name, release_year, genre_name FROM catalog_items WHERE item_id = ? LIMIT 1'
    );
    $statement->bind_param('i', $id);
    $statement->execute();
    $book = $statement->get_result()->fetch_assoc() ?: null;
}

renderHeader('Book Details | ShelfTrack Library Portal');
?>
<section class="card">
    <h1>Book details</h1>

    <?php if ($book === null): ?>
        <p>No book was found for the selected catalog code.</p>
        <div class="actions">
            <a class="button button-secondary" href="<?= assetUrl('books/search.php') ?>">Try another search</a>
            <a class="button button-secondary" href="<?= assetUrl('books/list.php') ?>">View catalog</a>
        </div>
    <?php else: ?>
        <div class="result-list">
            <div class="result-item"><strong>Catalog code:</strong> <?= escape((string) $book['item_id']) ?></div>
            <div class="result-item"><strong>Title:</strong> <?= escape($book['title_name']) ?></div>
            <div class="result-item"><strong>Author:</strong> <?= escape($book['author_name']) ?></div>
            <div class="result-item"><strong>Release year:</strong> <?= escape((string) $book['release_year']) ?></div>
            <div class="result-item"><strong>Genre:</strong> <?= escape($book['genre_name']) ?></div>
        </div>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/edit.php') ?>?id=<?= escape((string) $book['item_id']) ?>">Edit book</a>
            <a class="button button-secondary" href="<?= assetUrl('books/list.php') ?>">Back to catalog</a>
        </div>
    <?php endif; ?>
</section>
<?php renderFooter(); ?>
