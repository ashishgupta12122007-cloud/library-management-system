<?php
require '../includes/auth.php';
require '../config/db.php';

$book_id   = $_POST['book_id'];
$member_id = $_POST['member_id'];

$stmt = $pdo->prepare("SELECT available_copies FROM books WHERE book_id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book || $book['available_copies'] < 1) {
    die("No copies available for this book.");
}

$pdo->beginTransaction();
$pdo->prepare("INSERT INTO issues (book_id, member_id, librarian_id, issue_date, due_date)
               VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))")
    ->execute([$book_id, $member_id, $_SESSION['librarian_id']]);
$pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE book_id = ?")
    ->execute([$book_id]);
$pdo->commit();

header("Location: ../index.php?msg=issued");