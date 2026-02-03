<?php
require "../includes/auth.php";
require "../config/db.php";

// Ensure CSRF token exists
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['csrf_token'] ?? '') !== $_SESSION['csrf_token']) {
        die("CSRF validation failed.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO books (title, author, genre, year) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sssi",
        $_POST['title'],
        $_POST['author'],
        $_POST['genre'],
        $_POST['year']
    );
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Book</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="add-book-box">
  <h2>Add Book</h2>
  <form method="POST">
    <input type="text" name="title" required placeholder="Book title">
    <input type="text" name="author" required placeholder="Author name">
    <input type="text" name="genre" placeholder="Genre">
    <input type="number" name="year" placeholder="Year">

    <!-- CSRF token -->
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <button type="submit">Add Book</button>
  </form>
</div>

</body>
</html>
