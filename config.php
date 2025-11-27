<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'assessment_database');
define('DB_USER', 'root');
define('DB_PASS', '');

function db(): mysqli
{
    static $connection;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $connection = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($connection->connect_error) {
        throw new RuntimeException('Database connection failed: ' . $connection->connect_error);
    }

    $connection->set_charset('utf8mb4');
    return $connection;
}

/**
 * Build an absolute URL for an asset relative to the project root.
 */
function asset(string $relativePath): string
{
    $relativePath = '/' . ltrim($relativePath, '/');
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT'])
        ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/'))
        : '';
    $projectRoot = str_replace('\\', '/', __DIR__);
    $base = '';

    if ($documentRoot && str_starts_with($projectRoot, $documentRoot)) {
        $base = substr($projectRoot, strlen($documentRoot));
    }

    return rtrim($base ?: '', '/') . $relativePath;
}

/**
 * Convenience helper that indicates whether a user session is active.
 */
function isAuthenticated(): bool
{
    return !empty($_SESSION['user']);
}

/**
 * Ensure the user is logged in before accessing the protected page.
 */
function requireAuth(): void
{
    if (!isAuthenticated()) {
        header('Location: ' . asset('login.php'));
        exit;
    }
}

/**
 * When the user is already authenticated.
 */
function redirectIfAuthenticated(): void
{
    if (isAuthenticated()) {
        header('Location: ' . asset('dashboard.php'));
        exit;
    }
}

/**
 * Return the current logged in user's information array (if available).
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

