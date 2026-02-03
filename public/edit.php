<?php
require "../includes/auth.php";
require "../config/db.php";

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST['csrf_token'] ?? '') !== $_SESSION['csrf_token']) {
        die("CSRF validation failed.");
    }

    $stmt = $conn->prepare(
        "UPDATE books SET title=?, author=?, genre=?, year=? WHERE id=?"
    );
    $stmt->bind_param(
        "sssii",
        $_POST['title'],
        $_POST['author'],
        $_POST['genre'],
        $_POST['year'],
        $id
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
<title>Edit Book</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-box">
<h2>Edit Book</h2>

<form method="POST">
    <input name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
    <input name="author" value="<?= htmlspecialchars($book['author']) ?>" required>
    <input name="genre" value="<?= htmlspecialchars($book['genre']) ?>">
    <input name="year" value="<?= (int)$book['year'] ?>">

    <!-- CSRF token -->
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <button>Update Book</button>
</form>

</div>
</body>
</html>
