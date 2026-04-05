<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();
renderHeader('Search Book | ShelfTrack Library Portal');
?>
<section class="card">
    <h1>Search a book</h1>
    <p>Enter the catalog code to open a specific book record.</p>

    <form class="form-grid" method="get" action="<?= assetUrl('books/show.php') ?>">
        <div>
            <label for="id">Catalog code</label>
            <input id="id" name="id" type="number" min="1" required>
        </div>
        <div class="actions">
            <button class="button button-primary" type="submit">Search</button>
            <a class="button button-secondary" href="<?= assetUrl('dashboard.php') ?>">Back</a>
        </div>
    </form>
</section>
<?php renderFooter(); ?>
