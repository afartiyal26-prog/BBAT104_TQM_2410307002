<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$error = '';
$questionText = '';
$optA = '';
$optB = '';
$optC = '';
$optD = '';
$correctOpt = 'A';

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
        $error = 'Options A, B, C, and D must all be distinct (Poka-Yoke check).';
    } elseif (!in_array($correctOpt, ['A', 'B', 'C', 'D'], true)) {
        $error = 'Please choose a valid correct option (A, B, C, or D).';
    } else {
        try {
            $stmt = $conn->prepare('INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssss', $questionText, $optA, $optB, $optC, $optD, $correctOpt);
            $stmt->execute();
            $stmt->close();

            header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?msg=' . urlencode('Question added successfully.'));
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log('Add question error: ' . $e->getMessage());
            $error = 'Failed to save question in database.';
        }
    }
}

$pageTitle = 'Add Question - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card" style="max-width: 680px; margin: 0 auto;">
    <h2>Add New Question</h2>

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

        <button type="submit" class="btn btn-primary">Save Question</button>
        <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/admin/manage_questions.php" class="btn btn-secondary">Cancel</a>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>