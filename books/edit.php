<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'Select a valid catalog item to edit.');
    redirectTo('/books/list.php');
}

$connection = databaseConnection();
$statement = $connection->prepare(
    'SELECT item_id, title_name, author_name, release_year, genre_name FROM catalog_items WHERE item_id = ? LIMIT 1'
);
$statement->bind_param('i', $id);
$statement->execute();
$book = $statement->get_result()->fetch_assoc();

if (!$book) {
    setFlash('error', 'Book not found.');
    redirectTo('/books/list.php');
}

renderHeader('Edit Book | ShelfTrack Library Portal');
?>
<section class="card">
    <h1>Edit book</h1>
    <p>Update the selected record and save the new values.</p>

    <form class="form-grid" method="post" action="<?= assetUrl('books/update.php') ?>">
        <input type="hidden" name="item_id" value="<?= escape((string) $book['item_id']) ?>">
        <div>
            <label for="title_name">Title</label>
            <input id="title_name" name="title_name" type="text" maxlength="180" value="<?= escape($book['title_name']) ?>" required>
        </div>
        <div>
            <label for="author_name">Author</label>
            <input id="author_name" name="author_name" type="text" maxlength="180" value="<?= escape($book['author_name']) ?>" required>
        </div>
        <div>
            <label for="release_year">Release year</label>
            <input id="release_year" name="release_year" type="number" min="1500" max="2100" value="<?= escape((string) $book['release_year']) ?>" required>
        </div>
        <div>
            <label for="genre_name">Genre</label>
            <input id="genre_name" name="genre_name" type="text" maxlength="100" value="<?= escape($book['genre_name']) ?>" required>
        </div>
        <div class="actions">
            <button class="button button-primary" type="submit">Save changes</button>
            <a class="button button-secondary" href="<?= assetUrl('books/show.php') ?>?id=<?= escape((string) $book['item_id']) ?>">Cancel</a>
        </div>
    </form>
</section>
<?php renderFooter(); ?>
