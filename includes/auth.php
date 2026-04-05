<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        setFlash('error', 'Please sign in to continue.');
        redirectTo('/index.php');
    }
}
