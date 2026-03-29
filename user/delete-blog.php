<?php
session_start();
include_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /RAW/login.php");
    exit();
}

$blog_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if ($blog_id) {
    // Check if the blog belongs to the user
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $blog_id, $user_id);
    $stmt->execute();
}

header("Location: /RAW/user/dashboard.php");
exit();
?>
