<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();
renderHeader('Add Book | ShelfTrack Library Portal');
?>
<section class="card">
    <h1>Add a book</h1>
    <p>Fill in the catalog information below. The catalog code is generated automatically.</p>

    <form class="form-grid" method="post" action="<?= assetUrl('books/store.php') ?>">
        <div>
            <label for="title_name">Title</label>
            <input id="title_name" name="title_name" type="text" maxlength="180" required>
        </div>
        <div>
            <label for="author_name">Author</label>
            <input id="author_name" name="author_name" type="text" maxlength="180" required>
        </div>
        <div>
            <label for="release_year">Release year</label>
            <input id="release_year" name="release_year" type="number" min="1500" max="2100" required>
        </div>
        <div>
            <label for="genre_name">Genre</label>
            <input id="genre_name" name="genre_name" type="text" maxlength="100" required>
        </div>
        <div class="actions">
            <button class="button button-primary" type="submit">Save book</button>
            <a class="button button-secondary" href="<?= assetUrl('dashboard.php') ?>">Cancel</a>
        </div>
    </form>
</section>
<?php renderFooter(); ?>
