<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getBaseUrl(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $parts = explode('/', trim($scriptName, '/'));

    if (!empty($parts[0]) && in_array($parts[0], ['admin', 'student', 'includes', 'config', 'database', 'assets'], true)) {
        return '';
    }

    if (!empty($parts[0])) {
        return '/' . $parts[0];
    }

    return '';
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_role']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl() . '/login.php');
        exit;
    }
}

function requireRole(string $requiredRole): void
{
    requireLogin();
    if ($_SESSION['user_role'] !== $requiredRole) {
        if ($_SESSION['user_role'] === 'admin') {
            header('Location: ' . getBaseUrl() . '/admin/dashboard.php');
        } else {
            header('Location: ' . getBaseUrl() . '/student/dashboard.php');
        }
        exit;
    }
}

function escapeHtml(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}