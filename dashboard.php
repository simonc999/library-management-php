<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

requireLogin();

$connection = databaseConnection();
$totalBooks = (int) $connection->query('SELECT COUNT(*) AS total FROM catalog_items')->fetch_assoc()['total'];
$totalGenres = (int) $connection->query('SELECT COUNT(DISTINCT genre_name) AS total FROM catalog_items')->fetch_assoc()['total'];
$latestYear = $connection->query('SELECT MAX(release_year) AS latest_year FROM catalog_items')->fetch_assoc()['latest_year'];

renderHeader('Dashboard | ShelfTrack Library Portal');
?>
<section class="grid grid-two">
    <div class="kpi">
        <span>Total books</span>
        <strong><?= escape((string) $totalBooks) ?></strong>
    </div>
    <div class="kpi">
        <span>Genres in catalog</span>
        <strong><?= escape((string) $totalGenres) ?></strong>
    </div>
    <div class="kpi">
        <span>Most recent release year</span>
        <strong><?= escape((string) ($latestYear ?? '—')) ?></strong>
    </div>
</section>

<section class="grid grid-two" style="margin-top: 20px;">
    <article class="card">
        <h2>Add a new book</h2>
        <p>Register a new title in the catalog with author, year, and genre details.</p>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/create.php') ?>">Open form</a>
        </div>
    </article>

    <article class="card">
        <h2>Browse the collection</h2>
        <p>Review the full catalog in a sortable table ordered by year and title.</p>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/list.php') ?>">View catalog</a>
        </div>
    </article>

    <article class="card">
        <h2>Search by catalog code</h2>
        <p>Find a specific book instantly by its catalog ID and open its full details.</p>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/search.php') ?>">Search book</a>
        </div>
    </article>

    <article class="card">
        <h2>Edit existing entries</h2>
        <p>Update title, author, release year, or genre whenever a record changes.</p>
        <div class="actions">
            <a class="button button-primary" href="<?= assetUrl('books/list.php') ?>">Manage records</a>
        </div>
    </article>
</section>
<?php renderFooter(); ?>
