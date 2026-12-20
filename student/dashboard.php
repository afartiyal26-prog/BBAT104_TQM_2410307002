<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$userId = (int) $_SESSION['user_id'];
$totalQuestions = 0;
$attempts = [];

try {
    $qRes = $conn->query('SELECT COUNT(*) AS cnt FROM questions');
    $qRow = $qRes->fetch_assoc();
    $totalQuestions = (int) ($qRow['cnt'] ?? 0);

    $stmt = $conn->prepare('SELECT id, score, total_questions, percentage, submission_type, submitted_at FROM quiz_attempts WHERE user_id = ? ORDER BY submitted_at DESC');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $attempts[] = $row;
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Student dashboard error: ' . $e->getMessage());
}

$pageTitle = 'Student Dashboard - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Student', ENT_QUOTES, 'UTF-8') ?></h2>
    <p>Total Available Questions in Bank: <strong><?= $totalQuestions ?></strong></p>
    <p style="margin-top: 6px; color: #475569; font-size: 0.92rem;">
        Reliability (Q01): Your answers and timer are auto-saved in your browser while taking the quiz, and submitted automatically if time runs out.
    </p>

    <div style="margin-top: 14px;">
        <?php if ($totalQuestions > 0): ?>
            <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/quiz.php" class="btn btn-primary">Start / Resume Quiz</a>
        <?php else: ?>
            <div class="alert alert-info">No questions are available right now. Please ask the admin to add questions.</div>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <h3>Your Attempt History</h3>
    <?php if (empty($attempts)): ?>
        <p>You have not completed any quiz attempts yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Submission Type</th>
                        <th>Submitted At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attempts as $index => $att): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= (int) $att['score'] ?> / <?= (int) $att['total_questions'] ?></td>
                            <td><?= htmlspecialchars(number_format((float) $att['percentage'], 2), ENT_QUOTES, 'UTF-8') ?>%</td>
                            <td><?= htmlspecialchars($att['submission_type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($att['submitted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/result.php?attempt_id=<?= (int) $att['id'] ?>" class="btn btn-secondary">View Result</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>