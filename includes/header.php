<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = function_exists('getBaseUrl') ? getBaseUrl() : '';
$pageTitle = $pageTitle ?? 'Welcome to QuizPoint';
$loggedIn = isset($_SESSION['user_id'], $_SESSION['user_role']);
$userRole = $_SESSION['user_role'] ?? '';

$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isHomePage = (substr($currentScript, -10) === '/index.php');
$fallbackUrl = $loggedIn
    ? ($userRole === 'admin' ? $baseUrl . '/admin/dashboard.php' : $baseUrl . '/student/dashboard.php')
    : $baseUrl . '/index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
</head>
<body>
<div id="qp-preloader" class="qp-preloader" aria-hidden="true">
    <div class="qp-preloader-box">
        <p class="qp-preloader-title">Hello Welcome to QuizPoint</p>
        <p class="qp-preloader-quote">"Small consistent steps every day turn learning into mastery."</p>
    </div>
</div>

<header class="navbar">
    <div class="nav-brand">
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php" class="brand-logo">QuizPoint</a>
    </div>
    <nav class="nav-links">
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php">Home</a>
        <?php if ($loggedIn && $userRole === 'admin'): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/admin/dashboard.php">Dashboard</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/admin/manage_questions.php">Questions</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/admin/results.php">Results</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/logout.php" class="nav-pill">Logout</a>
        <?php elseif ($loggedIn && $userRole === 'student'): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/student/dashboard.php">Dashboard</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/student/quiz.php">Take Quiz</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/logout.php" class="nav-pill">Logout</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/login.php">Login</a>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/register.php" class="nav-pill">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>

<main class="main-container">
    <?php if (!$isHomePage): ?>
        <div class="page-toolbar">
            <button type="button" class="btn-back" data-fallback="<?= htmlspecialchars($fallbackUrl, ENT_QUOTES, 'UTF-8') ?>" onclick="handleSmartBack(this)">
                ← Back
            </button>
        </div>
    <?php endif; ?>