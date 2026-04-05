<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$itemId = (int) ($_POST['item_id'] ?? 0);
$title = trim($_POST['title_name'] ?? '');
$author = trim($_POST['author_name'] ?? '');
$year = (int) ($_POST['release_year'] ?? 0);
$genre = trim($_POST['genre_name'] ?? '');

if ($itemId <= 0 || $title === '' || $author === '' || $year <= 0 || $genre === '') {
    setFlash('error', 'Please complete all fields before saving.');
    redirectTo('/books/list.php');
}

if ($year < 1500 || $year > 2100) {
    setFlash('error', 'Please enter a valid release year.');
    redirectTo('/books/edit.php?id=' . $itemId);
}

$connection = databaseConnection();
$statement = $connection->prepare(
    'UPDATE catalog_items SET title_name = ?, author_name = ?, release_year = ?, genre_name = ? WHERE item_id = ?'
);
$statement->bind_param('ssisi', $title, $author, $year, $genre, $itemId);
$statement->execute();

setFlash('success', 'Book record updated successfully.');
redirectTo('/books/show.php?id=' . $itemId);
