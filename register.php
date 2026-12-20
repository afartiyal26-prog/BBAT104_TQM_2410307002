<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . getBaseUrl() . ($_SESSION['user_role'] === 'admin' ? '/admin/dashboard.php' : '/student/dashboard.php'));
    exit;
}

$error = '';
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) < 2) {
        $error = 'Please enter a valid full name (at least 2 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and Confirm Password do not match.';
    } else {
        try {
            $checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $checkStmt->bind_param('s', $email);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                $error = 'This email is already registered. Please log in instead.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $role = 'student';

                $insertStmt = $conn->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');
                $insertStmt->bind_param('ssss', $fullName, $email, $passwordHash, $role);
                $insertStmt->execute();

                $newUserId = (int) $conn->insert_id;
                $insertStmt->close();
                $checkStmt->close();

                session_regenerate_id(true);
                $_SESSION['user_id'] = $newUserId;
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = $role;

                header('Location: ' . getBaseUrl() . '/student/dashboard.php');
                exit;
            }
            $checkStmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log('Register error: ' . $e->getMessage());
            $error = 'Unable to register right now. Please try again.';
        }
    }
}

$pageTitle = 'Sign Up - QuizPoint';
require_once __DIR__ . '/includes/header.php';
$base = htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8');
?>

<section class="auth-card">
    <div class="auth-header">
        <h2>Student Sign Up</h2>
        <p>Create your student account to take quizzes and track results.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password (min 6 characters) *</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter your password" required>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Sign Up</button>
        </div>
    </form>

    <div class="auth-footer-link">
        <span>Already registered?</span>
        <a href="<?= $base ?>/login.php">Login here</a>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>