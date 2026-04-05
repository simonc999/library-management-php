<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$title = trim($_POST['title_name'] ?? '');
$author = trim($_POST['author_name'] ?? '');
$year = trim($_POST['release_year'] ?? '');
$genre = trim($_POST['genre_name'] ?? '');

if ($title === '' || $author === '' || $year === '' || $genre === '') {
    setFlash('error', 'All book fields are required.');
    redirectTo('/books/create.php');
}

$yearValue = (int) $year;
if ($yearValue < 1500 || $yearValue > 2100) {
    setFlash('error', 'Please enter a valid release year.');
    redirectTo('/books/create.php');
}

$connection = databaseConnection();
$statement = $connection->prepare(
    'INSERT INTO catalog_items (title_name, author_name, release_year, genre_name) VALUES (?, ?, ?, ?)'
);
$statement->bind_param('ssis', $title, $author, $yearValue, $genre);
$statement->execute();

setFlash('success', 'Book added successfully to the catalog.');
redirectTo('/books/list.php');
