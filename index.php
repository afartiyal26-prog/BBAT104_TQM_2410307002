<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Welcome to QuizPoint';
require_once __DIR__ . '/includes/header.php';
$base = htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8');
?>

<section class="hero-card">
    <h1 class="hero-title">Hello Welcome to QuizPoint</h1>
    <p class="hero-sub">
        "Every question you attempt is a chance to learn something new—stay focused, trust your preparation, and keep moving forward."
    </p>

    <div class="hero-actions">
        <a href="<?= $base ?>/register.php" class="btn btn-primary">Sign Up</a>
        <a href="<?= $base ?>/login.php" class="btn btn-secondary">Login</a>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>