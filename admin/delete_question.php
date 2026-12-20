<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$questionId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($questionId <= 0) {
    header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Invalid question ID.'));
    exit;
}

try {
    $stmt = $conn->prepare('DELETE FROM questions WHERE id = ?');
    $stmt->bind_param('i', $questionId);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected > 0) {
        header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?msg=' . urlencode('Question deleted successfully.'));
    } else {
        header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Question not found.'));
    }
    exit;
} catch (mysqli_sql_exception $e) {
    error_log('Delete question error: ' . $e->getMessage());
    header('Location: ' . getBaseUrl() . '/admin/manage_questions.php?err=' . urlencode('Could not delete question.'));
    exit;
}