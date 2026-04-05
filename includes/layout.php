<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function renderHeader(string $title): void
{
    $flash = getFlash();
    $user = currentUser();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= escape($title) ?></title>
        <link rel="stylesheet" href="<?= assetUrl('assets/css/styles.css') ?>">
    </head>
    <body>
    <div class="page-shell">
        <header class="topbar">
            <div>
                <a class="brand" href="<?= assetUrl('dashboard.php') ?>">ShelfTrack Library Portal</a>
                <p class="tagline">Manage books, access the catalog, and keep the library organized.</p>
            </div>
            <nav class="topbar-actions">
                <?php if ($user !== null): ?>
                    <span class="welcome">Signed in as <?= escape($user) ?></span>
                    <a class="button button-secondary" href="<?= assetUrl('dashboard.php') ?>">Dashboard</a>
                    <a class="button button-secondary" href="<?= assetUrl('logout.php') ?>">Logout</a>
                <?php endif; ?>
            </nav>
        </header>

        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= escape($flash['type']) ?>">
                <?= escape($flash['message']) ?>
            </div>
        <?php endif; ?>
    <?php
}

function renderFooter(): void
{
    ?>
        <footer class="footer">
            <p>Built with PHP, MySQL, and a focused interface for small library workflows.</p>
        </footer>
    </div>
    </body>
    </html>
    <?php
}
