<?php
require "../config/db.php";

$search  = $_GET['search'] ?? '';
$genre   = $_GET['genre'] ?? '';
$yearMin = $_GET['yearMin'] ?? '';
$yearMax = $_GET['yearMax'] ?? '';

$sql = "SELECT * FROM books WHERE (title LIKE ? OR author LIKE ?)";
$params = [];
$types  = "";

$searchTerm = "%$search%";
$params[] = $searchTerm;
$params[] = $searchTerm;
$types .= "ss";

if (!empty($genre)) {
    $sql .= " AND genre = ?";
    $params[] = $genre;
    $types .= "s";
}

if (!empty($yearMin)) {
    $sql .= " AND year >= ?";
    $params[] = (int)$yearMin;
    $types .= "i";
}

if (!empty($yearMax)) {
    $sql .= " AND year <= ?";
    $params[] = (int)$yearMax;
    $types .= "i";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search Results</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="top-bar">
  <h1>Library Admin</h1>
  <a href="dashboard.php">Back to Dashboard</a>
</header>

<table>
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
<?php while ($b = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($b['title']) ?></td>
<td><?= htmlspecialchars($b['author']) ?></td>
<td><?= htmlspecialchars($b['genre']) ?></td>
<td><?= (int)$b['year'] ?></td>
<td>
<a href="edit.php?id=<?= $b['id'] ?>">Edit</a>
<a href="delete.php?id=<?= $b['id'] ?>" onclick="return confirm('Delete this book?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</body>
</html>
