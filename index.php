<?php
require 'includes/auth.php';
require 'config/db.php';

$totalBooks   = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMembers = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$issued       = $pdo->query("SELECT COUNT(*) FROM issues WHERE return_date IS NULL")->fetchColumn();
$overdue      = $pdo->query("SELECT COUNT(*) FROM issues WHERE return_date IS NULL AND due_date < CURDATE()")->fetchColumn();
$unpaidFines  = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM fines WHERE paid = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
<p>Total books: <?= $totalBooks ?></p>
<p>Total members: <?= $totalMembers ?></p>
<p>Books issued: <?= $issued ?></p>
<p>Overdue: <?= $overdue ?></p>
<p>Unpaid fines: ₹<?= $unpaidFines ?></p>
<a href="logout.php">Logout</a>
</body>
</html>