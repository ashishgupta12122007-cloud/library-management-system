<?php
session_start();
require 'config/db.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM librarians WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $lib = $stmt->fetch();

    if ($lib && password_verify($_POST['password'], $lib['password_hash'])) {
        $_SESSION['librarian_id'] = $lib['librarian_id'];
        $_SESSION['full_name'] = $lib['full_name'];
        header("Location: index.php");
        exit;
    }
    $error = "Wrong username or password";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Librarian Login</h2>
<p style="color:red"><?= $error ?></p>
<form method="post">
    Username: <input name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
</body>
</html>