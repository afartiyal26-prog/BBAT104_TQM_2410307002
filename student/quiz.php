<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$questions = [];
$error = '';

try {
    $result = $conn->query('SELECT id, question_text, option_a, option_b, option_c, option_d FROM questions ORDER BY id ASC');
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
} catch (mysqli_sql_exception $e) {
    error_log('Load quiz error: ' . $e->getMessage());
    $error = 'Unable to load quiz questions right now.';
}

$durationSeconds = max(60, count($questions) * 60);
$quizDraftKey = 'quizpoint_draft_user_' . (int) $_SESSION['user_id'];

$pageTitle = 'Take Quiz - QuizPoint';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h2>Online Quiz Attempt</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php elseif (empty($questions)): ?>
        <div class="alert alert-info">No questions found in the question bank.</div>
    <?php else: ?>
        <div id="draft-restored-notice" class="alert alert-info" style="display: none;">
            Previous quiz draft and timer restored automatically (Q01: Reliability).
        </div>

        <div class="quiz-top-bar">
            <div>
                <strong>Total Questions:</strong> <?= count($questions) ?>
            </div>
            <div class="timer-text">
                Time Remaining: <span id="quiz-timer">--:--</span>
            </div>
        </div>

        <form id="quiz-attempt-form" method="POST" action="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/submit_quiz.php" data-quiz-key="<?= htmlspecialchars($quizDraftKey, ENT_QUOTES, 'UTF-8') ?>" data-duration-seconds="<?= $durationSeconds ?>">
            <input type="hidden" id="submission-type-input" name="submission_type" value="manual">

            <?php foreach ($questions as $idx => $q): ?>
                <?php $qId = (int) $q['id']; ?>
                <div class="question-box">
                    <p><strong>Q<?= $idx + 1 ?>. <?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?></strong></p>

                    <label class="option-label">
                        <input type="radio" name="answers[<?= $qId ?>]" value="A">
                        <span><strong>A.</strong> <?= htmlspecialchars($q['option_a'], ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="answers[<?= $qId ?>]" value="B">
                        <span><strong>B.</strong> <?= htmlspecialchars($q['option_b'], ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="answers[<?= $qId ?>]" value="C">
                        <span><strong>C.</strong> <?= htmlspecialchars($q['option_c'], ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="answers[<?= $qId ?>]" value="D">
                        <span><strong>D.</strong> <?= htmlspecialchars($q['option_d'], ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Submit Quiz</button>
                <a href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') ?>/student/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>