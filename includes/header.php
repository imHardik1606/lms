<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management Module</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; color:#222; }
        .navbar { background:#1f4e79; padding:15px 20px; }
        .navbar a { color:#fff; margin-right:15px; text-decoration:none; font-weight:bold; }
        .container { max-width:1100px; margin:25px auto; background:#fff; padding:25px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
        h1,h2 { margin-top:0; color:#1f4e79; }
        form { margin-bottom:25px; }
        .grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:15px; }
        input, select, button { width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; }
        button { background:#1f4e79; color:white; border:none; cursor:pointer; font-weight:bold; }
        button:hover { background:#163a59; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; }
        th { background:#eef4fa; }
        .message { padding:12px; margin-bottom:15px; border-radius:4px; }
        .success { background:#e8f7e8; color:#216b21; }
        .error { background:#fdeaea; color:#8c1d1d; }
        .muted { color:#666; font-size:14px; }
        .inline-form { margin:0; }
        .actions { display:flex; gap:10px; align-items:center; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="students.php">Manage Students</a>
        <a href="books.php">Manage Books</a>
        <a href="issue_book.php">Issue / Return Book</a>
        <a href="report_book.php">Report</a>
    </div>
    <div class="container">
        <?php if (isset($_GET['message'])): ?>
            <div class="message <?php echo h($_GET['type'] ?? 'success'); ?>">
                <?php echo h($_GET['message']); ?>
            </div>
        <?php endif; ?>
