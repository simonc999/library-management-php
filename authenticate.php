<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    setFlash('error', 'Username and password are required.');
    redirectTo('/index.php');
}

try {
    $connection = databaseConnection();
    $statement = $connection->prepare(
        'SELECT user_id, user_name, user_passhash FROM portal_users WHERE user_name = ? LIMIT 1'
    );
    $statement->bind_param('s', $username);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($password, $user['user_passhash'])) {
        setFlash('error', 'Invalid login credentials.');
        redirectTo('/index.php');
    }

    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['display_name'] = $user['user_name'];

    setFlash('success', 'Login successful. Welcome back!');
    redirectTo('/dashboard.php');
} catch (Throwable $exception) {
    setFlash('error', 'Unable to sign in right now. Please verify the database connection.');
    redirectTo('/index.php');
}
