<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . getBaseUrl() . ($_SESSION['user_role'] === 'admin' ? '/admin/dashboard.php' : '/student/dashboard.php'));
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid email address and password.';
    } else {
        try {
            $stmt = $conn->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: ' . getBaseUrl() . '/admin/dashboard.php');
                } else {
                    header('Location: ' . getBaseUrl() . '/student/dashboard.php');
                }
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'Login service is temporarily unavailable. Please try again.';
        }
    }
}

$pageTitle = 'Login - QuizPoint';
require_once __DIR__ . '/includes/header.php';
$base = htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8');
?>

<section class="auth-card">
    <div class="auth-header">
        <span class="hero-kicker">Welcome Back</span>
        <h2>Login to QuizPoint</h2>
        <p>Sign in with your student or admin account to continue.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </div>
    </form>

    <div class="auth-footer-link">
        <span>New student?</span>
        <a href="<?= $base ?>/register.php">Create an account (Sign Up)</a>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>