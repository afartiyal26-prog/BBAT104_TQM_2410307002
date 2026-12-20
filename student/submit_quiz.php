<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . getBaseUrl() . '/student/quiz.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$submittedAnswers = $_POST['answers'] ?? [];
$submissionTypeRaw = $_POST['submission_type'] ?? 'manual';
$submissionType = ($submissionTypeRaw === 'auto_timeout') ? 'auto_timeout' : 'manual';

try {
    $stmt = $conn->prepare('SELECT id, correct_option FROM questions ORDER BY id ASC');
    $stmt->execute();
    $res = $stmt->get_result();

    $questionsList = [];
    while ($row = $res->fetch_assoc()) {
        $questionsList[(int) $row['id']] = $row['correct_option'];
    }
    $stmt->close();

    $totalQuestions = count($questionsList);
    if ($totalQuestions === 0) {
        header('Location: ' . getBaseUrl() . '/student/dashboard.php');
        exit;
    }

    $score = 0;
    foreach ($questionsList as $qId => $correctOpt) {
        $chosen = isset($submittedAnswers[$qId]) ? strtoupper(trim((string) $submittedAnswers[$qId])) : '';
        if (in_array($chosen, ['A', 'B', 'C', 'D'], true) && $chosen === $correctOpt) {
            $score++;
        }
    }

    $percentage = round(($score / $totalQuestions) * 100, 2);

    $insertStmt = $conn->prepare('INSERT INTO quiz_attempts (user_id, score, total_questions, percentage, submission_type) VALUES (?, ?, ?, ?, ?)');
    $insertStmt->bind_param('iiids', $userId, $score, $totalQuestions, $percentage, $submissionType);
    $insertStmt->execute();
    $attemptId = (int) $conn->insert_id;
    $insertStmt->close();

    header('Location: ' . getBaseUrl() . '/student/result.php?attempt_id=' . $attemptId);
    exit;
} catch (mysqli_sql_exception $e) {
    error_log('Submit quiz error: ' . $e->getMessage());
    $pageTitle = 'Submission Error - QuizPoint';
    require_once __DIR__ . '/../includes/header.php';
    echo '<section class="card"><div class="alert alert-error">Could not save your quiz submission. Please try again.</div><a href="' . htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8') . '/student/quiz.php" class="btn btn-primary">Back to Quiz</a></section>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}