<?php
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect_with_message($location, $message, $type = 'success') {
    header('Location: ' . $location . '?message=' . urlencode($message) . '&type=' . urlencode($type));
    exit;
}

function get_active_borrow_count(PDO $pdo, int $studentId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE student_id = ? AND return_date IS NULL");
    $stmt->execute([$studentId]);
    return (int)$stmt->fetchColumn();
}

function is_book_available(PDO $pdo, int $bookId): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE book_id = ? AND return_date IS NULL");
    $stmt->execute([$bookId]);
    return (int)$stmt->fetchColumn() === 0;
}

function get_students(PDO $pdo): array {
    return $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
}

function get_books(PDO $pdo): array {
    return $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
}

function get_available_books(PDO $pdo): array {
    $sql = "SELECT b.* FROM books b WHERE NOT EXISTS (
                SELECT 1 FROM issues i WHERE i.book_id = b.id AND i.return_date IS NULL
            ) ORDER BY b.id DESC";
    return $pdo->query($sql)->fetchAll();
}

function get_active_issues(PDO $pdo): array {
    $sql = "SELECT i.id, s.student_name, s.roll_no, b.book_title, b.book_isbn, i.issue_date, i.due_date
            FROM issues i
            INNER JOIN students s ON s.id = i.student_id
            INNER JOIN books b ON b.id = i.book_id
            WHERE i.return_date IS NULL
            ORDER BY i.issue_date DESC";
    return $pdo->query($sql)->fetchAll();
}
?>
