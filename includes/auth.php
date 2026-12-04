<?php
session_start();
if (!isset($_SESSION['librarian_id'])) {
    header("Location: /library-management-system/login.php");
    exit;
}