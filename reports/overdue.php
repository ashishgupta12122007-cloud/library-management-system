<?php
require '../includes/auth.php';
require '../config/db.php';

$overdue = $pdo->query("
    SELECT b.title, m.full_name, i.issue_date, i.due_date,
           DATEDIFF(CURDATE(), i.due_date) AS days_late
    FROM issues i
    JOIN books b   ON b.book_id = i.book_id
    JOIN members m ON m.member_id = i.member_id
    WHERE i.return_date IS NULL AND i.due_date < CURDATE()
    ORDER BY days_late DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Overdue Books</title></head>
<body>
<h2>Overdue Books</h2>
<a href="../index.php">Dashboard</a>

<table border="1" cellpadding="6">
    <tr>
        <th>Book</th><th>Member</th><th>Issued</th><th>Due</th><th>Days Late</th>
    </tr>
    <?php foreach ($overdue as $o): ?>
    <tr>
        <td><?= htmlspecialchars($o['title']) ?></td>
        <td><?= htmlspecialchars($o['full_name']) ?></td>
        <td><?= $o['issue_date'] ?></td>
        <td><?= $o['due_date'] ?></td>
        <td><?= $o['days_late'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>