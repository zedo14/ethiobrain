<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (ob_get_level() === 0) {
    ob_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_role(array $allowed): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'], $allowed, true)) {
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
}
?>
