<?php
require '../includes/auth.php';
require '../config/db.php';

$categories = $pdo->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO books
        (isbn, title, author, publisher, publish_year, category_id, total_copies, available_copies)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $copies = (int) $_POST['total_copies'];
    $stmt->execute([
        $_POST['isbn'] ?: null,
        $_POST['title'],
        $_POST['author'],
        $_POST['publisher'],
        $_POST['publish_year'],
        $_POST['category_id'],
        $copies,
        $copies
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Book</title></head>
<body>
<h2>Add Book</h2>
<a href="index.php">Back to books</a>
<form method="post">
    ISBN: <input name="isbn"><br><br>
    Title: <input name="title" required><br><br>
    Author: <input name="author" required><br><br>
    Publisher: <input name="publisher"><br><br>
    Year: <input name="publish_year" type="number"><br><br>
    Category:
    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>
    Total copies: <input name="total_copies" type="number" min="1" value="1" required><br><br>
    <button type="submit">Save Book</button>
</form>
</body>
</html>