<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$questions = [];
$statusMsg = $_GET['msg'] ?? '';
$errorMsg = $_GET['err'] ?? '';

try {
    $res = $conn->query('SELECT id, question_text, option_a, option_b, option_c, option_d, correct_option, created_at FROM questions ORDER BY id DESC');
    while ($row = $res->fetch_assoc()) {
        $questions[] = $row;
    }
} catch (mysqli_sql_exception $e) {
    error_log('Manage questions error: ' . $e->getMessage());
    $errorMsg = 'Unable to load questions.';
}

$pageTitle = 'Manage Questions - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h2>Question Bank (CRUD)</h2>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/add_question.php" class="btn btn-primary">+ Add Question</a>
    </div>

    <?php if ($statusMsg !== ''): ?>
        <div class="alert alert-success" style="margin-top: 12px;"><?= htmlspecialchars($statusMsg, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
        <div class="alert alert-error" style="margin-top: 12px;"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($questions)): ?>
        <p style="margin-top: 14px;">No questions in the database yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Options</th>
                        <th>Correct</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $q): ?>
                        <tr>
                            <td><?= (int) $q['id'] ?></td>
                            <td><?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                A: <?= htmlspecialchars($q['option_a'], ENT_QUOTES, 'UTF-8') ?><br>
                                B: <?= htmlspecialchars($q['option_b'], ENT_QUOTES, 'UTF-8') ?><br>
                                C: <?= htmlspecialchars($q['option_c'], ENT_QUOTES, 'UTF-8') ?><br>
                                D: <?= htmlspecialchars($q['option_d'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td><strong><?= htmlspecialchars($q['correct_option'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td style="white-space: nowrap;">
                                <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/edit_question.php?id=<?= (int) $q['id'] ?>" class="btn btn-secondary">Edit</a>
                                <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/delete_question.php?id=<?= (int) $q['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this question?');">Delete</a>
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