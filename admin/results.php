<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$results = [];
$error = '';

try {
    $sql = 'SELECT qa.id, u.full_name, u.email, qa.score, qa.total_questions, qa.percentage, qa.submission_type, qa.submitted_at
            FROM quiz_attempts qa
            INNER JOIN users u ON qa.user_id = u.id
            ORDER BY qa.submitted_at DESC';
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
} catch (mysqli_sql_exception $e) {
    error_log('Admin results error: ' . $e->getMessage());
    $error = 'Unable to load quiz attempt results.';
}

$pageTitle = 'All Quiz Results - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h2>Student Quiz Attempt Results</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php elseif (empty($results)): ?>
        <p>No quiz attempts recorded yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Submission Type</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $idx => $r): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= htmlspecialchars($r['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $r['score'] ?> / <?= (int) $r['total_questions'] ?></td>
                            <td><?= htmlspecialchars(number_format((float) $r['percentage'], 2), ENT_QUOTES, 'UTF-8') ?>%</td>
                            <td><?= htmlspecialchars($r['submission_type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($r['submitted_at'], ENT_QUOTES, 'UTF-8') ?></td>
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