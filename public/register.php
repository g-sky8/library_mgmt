<?php
require "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);

    if ($stmt->execute()) {
        $message = "Account created. You can now login.";
    } else {
        $message = "Email already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-box">
  <h2>Register Admin</h2>

  <form method="POST">
    <label>Email</label>
    <input type="email" name="email" required placeholder="example@email.com">

    <label>Password</label>
    <input type="password" name="password" required placeholder="Minimum 6 characters">

    <button type="submit">Register</button>
  </form>

  <?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <p class="switch"><a href="index.php">Back to Login</a></p>
</div>

</body>
</html>
