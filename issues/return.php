<?php
require '../includes/auth.php';
require '../config/db.php';

$issue_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM issues WHERE issue_id = ? AND return_date IS NULL");
$stmt->execute([$issue_id]);
$issue = $stmt->fetch();

if ($issue) {
    $days_late = max(0, (int) floor((time() - strtotime($issue['due_date'])) / 86400));
    $fine = $days_late * 5; // ₹5 per late day

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE issues SET return_date = CURDATE() WHERE issue_id = ?")
        ->execute([$issue_id]);
    $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE book_id = ?")
        ->execute([$issue['book_id']]);
    if ($fine > 0) {
        $pdo->prepare("INSERT INTO fines (issue_id, amount, paid) VALUES (?, ?, 0)")
            ->execute([$issue_id, $fine]);
    }
    $pdo->commit();
}

header("Location: ../index.php?msg=returned&fine=" . ($fine ?? 0));