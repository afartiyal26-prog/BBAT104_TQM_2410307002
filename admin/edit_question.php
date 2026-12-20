<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$questionId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($questionId <= 0) {
    header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Invalid question ID.'));
    exit;
}

$error = '';
$questionText = '';
$optA = '';
$optB = '';
$optC = '';
$optD = '';
$correctOpt = 'A';

try {
    $stmt = $conn->prepare('SELECT id, question_text, option_a, option_b, option_c, option_d, correct_option FROM questions WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $questionId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Question not found.'));
        exit;
    }

    $questionText = $row['question_text'];
    $optA = $row['option_a'];
    $optB = $row['option_b'];
    $optC = $row['option_c'];
    $optD = $row['option_d'];
    $correctOpt = $row['correct_option'];
} catch (mysqli_sql_exception $e) {
    error_log('Fetch question for edit error: ' . $e->getMessage());
    header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Unable to load question.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text'] ?? '');
    $optA = trim($_POST['option_a'] ?? '');
    $optB = trim($_POST['option_b'] ?? '');
    $optC = trim($_POST['option_c'] ?? '');
    $optD = trim($_POST['option_d'] ?? '');
    $correctOpt = strtoupper(trim($_POST['correct_option'] ?? 'A'));

    $distinctCount = count(array_unique([
        strtolower($optA),
        strtolower($optB),
        strtolower($optC),
        strtolower($optD)
    ]));

    if (strlen($questionText) < 5) {
        $error = 'Question text must be at least 5 characters long.';
    } elseif ($optA === '' || $optB === '' || $optC === '' || $optD === '') {
        $error = 'All four options (A, B, C, D) are required.';
    } elseif ($distinctCount < 4) {
        $error = 'Options A, B, C, and D must all be distinct.';
    } elseif (!in_array($correctOpt, ['A', 'B', 'C', 'D'], true)) {
        $error = 'Please choose a valid correct option.';
    } else {
        try {
            $updStmt = $conn->prepare('UPDATE questions SET question_text = ?, option_a = ?, option_b = ?, option_c = ?, option_d = ?, correct_option = ? WHERE id = ?');
            $updStmt->bind_param('ssssssi', $questionText, $optA, $optB, $optC, $optD, $correctOpt, $questionId);
            $updStmt->execute();
            $updStmt->close();

            header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?msg=' . urlencode('Question updated successfully.'));
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log('Update question error: ' . $e->getMessage());
            $error = 'Failed to update question.';
        }
    }
}

$pageTitle = 'Edit Question - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card" style="max-width: 680px; margin: 0 auto;">
    <h2>Edit Question #<?= $questionId ?></h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="question_text">Question Text *</label>
            <textarea id="question_text" name="question_text" rows="3" class="form-control" required><?= htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label for="option_a">Option A *</label>
            <input type="text" id="option_a" name="option_a" class="form-control" value="<?= htmlspecialchars($optA, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="option_b">Option B *</label>
            <input type="text" id="option_b" name="option_b" class="form-control" value="<?= htmlspecialchars($optB, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="option_c">Option C *</label>
            <input type="text" id="option_c" name="option_c" class="form-control" value="<?= htmlspecialchars($optC, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="option_d">Option D *</label>
            <input type="text" id="option_d" name="option_d" class="form-control" value="<?= htmlspecialchars($optD, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="correct_option">Correct Option *</label>
            <select id="correct_option" name="correct_option" class="form-control">
                <option value="A" <?= $correctOpt === 'A' ? 'selected' : '' ?>>A</option>
                <option value="B" <?= $correctOpt === 'B' ? 'selected' : '' ?>>B</option>
                <option value="C" <?= $correctOpt === 'C' ? 'selected' : '' ?>>C</option>
                <option value="D" <?= $correctOpt === 'D' ? 'selected' : '' ?>>D</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Question</button>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/manage_questions.php" class="btn btn-secondary">Cancel</a>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>