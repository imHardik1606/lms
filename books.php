<?php
require 'config/db.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookTitle = trim($_POST['book_title'] ?? '');
    $authorName = trim($_POST['author_name'] ?? '');
    $isbn = trim($_POST['book_isbn'] ?? '');

    if ($bookTitle === '' || $authorName === '' || $isbn === '') {
        redirect_with_message('books.php', 'All book fields are required.', 'error');
    }

    $stmt = $pdo->prepare("INSERT INTO books (book_title, author_name, book_isbn) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$bookTitle, $authorName, $isbn]);
        redirect_with_message('books.php', 'Book added successfully.');
    } catch (PDOException $e) {
        redirect_with_message('books.php', 'ISBN must be unique.', 'error');
    }
}

$books = get_books($pdo);
include 'includes/header.php';
?>
<h2>Manage Books</h2>
<form method="POST">
    <div class="grid">
        <div><input type="text" name="book_title" placeholder="Book Title" required></div>
        <div><input type="text" name="author_name" placeholder="Author Name" required></div>
        <div><input type="text" name="book_isbn" placeholder="ISBN" required></div>
        <div><button type="submit">Add Book</button></div>
    </div>
</form>
<table>
    <tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>
    <?php foreach ($books as $book): ?>
        <tr>
            <td><?php echo h($book['id']); ?></td>
            <td><?php echo h($book['book_title']); ?></td>
            <td><?php echo h($book['author_name']); ?></td>
            <td><?php echo h($book['book_isbn']); ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include 'includes/footer.php'; ?>
