<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$totalQuestions = 0;
$totalStudents = 0;
$totalAttempts = 0;

try {
    $qRes = $conn->query('SELECT COUNT(*) AS cnt FROM questions');
    $totalQuestions = (int) (($qRes->fetch_assoc())['cnt'] ?? 0);

    $uRes = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE role = 'student'");
    $totalStudents = (int) (($uRes->fetch_assoc())['cnt'] ?? 0);

    $aRes = $conn->query('SELECT COUNT(*) AS cnt FROM quiz_attempts');
    $totalAttempts = (int) (($aRes->fetch_assoc())['cnt'] ?? 0);
} catch (mysqli_sql_exception $e) {
    error_log('Admin dashboard error: ' . $e->getMessage());
}

$pageTitle = 'Admin Dashboard - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h2>Admin Dashboard</h2>
    <p>Logged in as <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></strong> (Quality Objective Q01: Reliability)</p>

    <div class="table-responsive" style="margin-top: 14px;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Total Questions</th>
                    <th>Registered Students</th>
                    <th>Total Quiz Attempts</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><?= $totalQuestions ?></strong></td>
                    <td><strong><?= $totalStudents ?></strong></td>
                    <td><strong><?= $totalAttempts ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/manage_questions.php" class="btn btn-primary">Manage Questions (CRUD)</a>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/add_question.php" class="btn btn-secondary">Add New Question</a>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/results.php" class="btn btn-secondary">View Student Results</a>
    </div>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>