<?php
session_start();
include_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /RAW/login.php");
    exit();
}

$blog_id = $_GET['id'] ?? null;

if ($blog_id) {
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->bind_param("i", $blog_id);
    $stmt->execute();
}

header("Location: /RAW/admin/dashboard.php");
exit();
?>
