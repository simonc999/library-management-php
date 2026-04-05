<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function basePath(): string
{
    static $basePath = null;

    if ($basePath !== null) {
        return $basePath;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $segments = array_values(array_filter(explode('/', trim($scriptName, '/'))));

    if (count($segments) <= 1) {
        $basePath = '';
        return $basePath;
    }

    $basePath = '/' . $segments[0];
    return $basePath;
}

function redirectTo(string $path): never
{
    header('Location: ' . basePath() . $path);
    exit;
}

function assetUrl(string $path): string
{
    return basePath() . '/' . ltrim($path, '/');
}

function escape(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function currentUser(): ?string
{
    return $_SESSION['display_name'] ?? null;
}
