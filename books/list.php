<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();

$connection = databaseConnection();
$result = $connection->query('SELECT item_id, title_name, author_name, release_year, genre_name FROM catalog_items ORDER BY release_year DESC, title_name ASC');
$books = $result->fetch_all(MYSQLI_ASSOC);

renderHeader('Catalog | ShelfTrack Library Portal');
?>
<section class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
        <div>
            <h1>Catalog</h1>
            <p>Complete list of books currently stored in the system.</p>
        </div>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/create.php') ?>">Add book</a>
            <a class="button button-secondary" href="<?= assetUrl('books/search.php') ?>">Search</a>
        </div>
    </div>

    <?php if ($books === []): ?>
        <p>No books are currently available in the catalog.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>Genre</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= escape((string) $book['item_id']) ?></td>
                        <td><?= escape($book['title_name']) ?></td>
                        <td><?= escape($book['author_name']) ?></td>
                        <td><?= escape((string) $book['release_year']) ?></td>
                        <td><?= escape($book['genre_name']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="button button-secondary" href="<?= assetUrl('books/show.php') ?>?id=<?= escape((string) $book['item_id']) ?>">View</a>
                                <a class="button button-secondary" href="<?= assetUrl('books/edit.php') ?>?id=<?= escape((string) $book['item_id']) ?>">Edit</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php renderFooter(); ?>
