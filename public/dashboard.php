<?php
require "../includes/auth.php";
require "../config/db.php";

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$result = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $result->fetch_all(MYSQLI_ASSOC);
$currentYear = date("Y");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/app.js" defer></script>
</head>
<body>

<header class="top-bar">
  <h1>Library Management System</h1>
  <div>
    <a href="add.php" class="add-book-btn">+ Add Book</a>
    <a href="logout.php">Logout</a>
  </div>
</header>

<form method="GET" action="search.php" class="filters">
  <input type="text" name="search" placeholder="Search title">

  <select name="genre">
    <option value="">All Genres</option>
    <option>Fiction</option>
    <option>Technology</option>
    <option>Self Help</option>
  </select>

  <select id="yearMin" name="yearMin">
    <option value="">Year from</option>
    <?php for ($y = 1900; $y <= $currentYear; $y++): ?>
      <option value="<?= $y ?>"><?= $y ?></option>
    <?php endfor; ?>
  </select>

  <select id="yearMax" name="yearMax">
    <option value="">Year to</option>
    <?php for ($y = 1900; $y <= $currentYear; $y++): ?>
      <option value="<?= $y ?>"><?= $y ?></option>
    <?php endfor; ?>
  </select>

  <button type="submit">Search</button>
</form>

<table id="booksTable">
<thead>
<tr>
  <th>Title</th>
  <th>Author</th>
  <th>Genre</th>
  <th>Year</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($books as $b): ?>
<tr>
  <td><?= htmlspecialchars($b['title']) ?></td>
  <td><?= htmlspecialchars($b['author']) ?></td>
  <td><?= htmlspecialchars($b['genre']) ?></td>
  <td><?= date('Y', strtotime($b['year'] . '-01-01')) ?></td>
  <td>
    <a href="edit.php?id=<?= $b['id'] ?>">Edit</a>
    <form method="POST" action="delete.php" style="display:inline;" onsubmit="return confirm('Delete book?')">
        <input type="hidden" name="id" value="<?= $b['id'] ?>">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit">Delete</button>
    </form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</body>
</html>
