<?php
require '../includes/auth.php';
require '../config/db.php';

$members = $pdo->query("SELECT * FROM members ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Members</title></head>
<body>
<h2>Members</h2>
<a href="../index.php">Dashboard</a>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
        <th>Type</th><th>Joined</th><th>Status</th>
    </tr>
    <?php foreach ($members as $m): ?>
    <tr>
        <td><?= $m['member_id'] ?></td>
        <td><?= htmlspecialchars($m['full_name']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['phone']) ?></td>
        <td><?= $m['member_type'] ?></td>
        <td><?= $m['join_date'] ?></td>
        <td><?= $m['status'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>