<?php
require '../includes/auth.php';
require '../config/db.php';

$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("
    SELECT b.*, c.name AS category
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.category_id
    WHERE b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?
    ORDER BY b.title
");
$like = "%$search%";
$stmt->execute([$like, $like, $like]);
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Books</title></head>
<body>
<h2>Books</h2>
<a href="../index.php">Dashboard</a> |
<a href="add.php">Add Book</a>

<form method="get">
    <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search title, author, ISBN">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="6">
    <tr>
        <th>ISBN</th><th>Title</th><th>Author</th><th>Category</th>
        <th>Publisher</th><th>Year</th><th>Available / Total</th>
    </tr>
    <?php foreach ($books as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['isbn']) ?></td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><?= htmlspecialchars($b['category'] ?? '') ?></td>
        <td><?= htmlspecialchars($b['publisher']) ?></td>
        <td><?= $b['publish_year'] ?></td>
        <td><?= $b['available_copies'] ?> / <?= $b['total_copies'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>