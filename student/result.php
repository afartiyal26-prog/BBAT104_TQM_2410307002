<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$userId = (int) $_SESSION['user_id'];
$attemptId = isset($_GET['attempt_id']) ? (int) $_GET['attempt_id'] : 0;
$attempt = null;

if ($attemptId > 0) {
    try {
        $stmt = $conn->prepare('SELECT id, score, total_questions, percentage, submission_type, submitted_at FROM quiz_attempts WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->bind_param('ii', $attemptId, $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $attempt = $res->fetch_assoc();
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        error_log('Result load error: ' . $e->getMessage());
    }
}

$pageTitle = 'Quiz Result - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card" style="max-width: 620px; margin: 0 auto;">
    <h2>Quiz Result</h2>

    <?php if (!$attempt): ?>
        <div class="alert alert-error">Result not found or access denied.</div>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
    <?php else: ?>
        <div class="alert alert-success">
            Your attempt has been recorded reliably in the database.
        </div>

        <table class="data-table">
            <tr>
                <th>Student Name</th>
                <td><?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Score</th>
                <td><strong><?= (int) $attempt['score'] ?> / <?= (int) $attempt['total_questions'] ?></strong></td>
            </tr>
            <tr>
                <th>Percentage</th>
                <td><strong><?= htmlspecialchars(number_format((float) $attempt['percentage'], 2), ENT_QUOTES, 'UTF-8') ?>%</strong></td>
            </tr>
            <tr>
                <th>Submission Type</th>
                <td><?= htmlspecialchars($attempt['submission_type'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Submitted At</th>
                <td><?= htmlspecialchars($attempt['submitted_at'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        </table>

        <div style="margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/quiz.php" class="btn btn-primary">Take Another Attempt</a>
            <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>