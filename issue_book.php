<?php
require 'config/db.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'issue') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $bookId = (int)($_POST['book_id'] ?? 0);

    if ($studentId <= 0 || $bookId <= 0) {
        redirect_with_message('issue_book.php', 'Please select a valid student and book.', 'error');
    }

    if (get_active_borrow_count($pdo, $studentId) >= 3) {
        redirect_with_message('issue_book.php', 'This student already has 3 active books.', 'error');
    }

    if (!is_book_available($pdo, $bookId)) {
        redirect_with_message('issue_book.php', 'This book is already taken by another student.', 'error');
    }

    $issueDate = date('Y-m-d');
    $dueDate = date('Y-m-d', strtotime('+14 days'));

    $stmt = $pdo->prepare("INSERT INTO issues (student_id, book_id, issue_date, due_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$studentId, $bookId, $issueDate, $dueDate]);
    redirect_with_message('issue_book.php', 'Book issued successfully. Due date: ' . $dueDate);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'return') {
    $issueId = (int)($_POST['issue_id'] ?? 0);
    if ($issueId <= 0) {
        redirect_with_message('issue_book.php', 'Invalid issue selected for return.', 'error');
    }

    $stmt = $pdo->prepare("UPDATE issues SET return_date = CURDATE() WHERE id = ? AND return_date IS NULL");
    $stmt->execute([$issueId]);
    redirect_with_message('issue_book.php', 'Book returned successfully.');
}

$students = get_students($pdo);
$availableBooks = get_available_books($pdo);
$activeIssues = get_active_issues($pdo);
include 'includes/header.php';
?>
<h2>Issue a Book</h2>
<p class="muted">Business rules: maximum 3 active books per student, one book can only be issued to one student at a time, and each issue gets a due date after 14 days.</p>
<form method="POST">
    <input type="hidden" name="action" value="issue">
    <div class="grid">
        <div>
            <select name="student_id" required>
                <option value="">Select Student</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo h($student['id']); ?>">
                        <?php echo h($student['student_name'] . ' (' . $student['roll_no'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <select name="book_id" required>
                <option value="">Select Available Book</option>
                <?php foreach ($availableBooks as $book): ?>
                    <option value="<?php echo h($book['id']); ?>">
                        <?php echo h($book['book_title'] . ' - ' . $book['book_isbn']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><button type="submit">Issue Book</button></div>
    </div>
</form>

<h2>Return a Book</h2>
<table>
    <tr><th>Issue ID</th><th>Student</th><th>Roll No</th><th>Book</th><th>Issue Date</th><th>Due Date</th><th>Action</th></tr>
    <?php if (!$activeIssues): ?>
        <tr><td colspan="7">No active borrowed books found.</td></tr>
    <?php endif; ?>
    <?php foreach ($activeIssues as $issue): ?>
        <tr>
            <td><?php echo h($issue['id']); ?></td>
            <td><?php echo h($issue['student_name']); ?></td>
            <td><?php echo h($issue['roll_no']); ?></td>
            <td><?php echo h($issue['book_title']); ?></td>
            <td><?php echo h($issue['issue_date']); ?></td>
            <td><?php echo h($issue['due_date']); ?></td>
            <td>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="action" value="return">
                    <input type="hidden" name="issue_id" value="<?php echo h($issue['id']); ?>">
                    <button type="submit">Return</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include 'includes/footer.php'; ?>
