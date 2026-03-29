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
    $stmt = $conn->prepare("SELECT is_publish FROM blogs WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $blog_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $blog = $result->fetch_assoc();
        $new_status = $blog['is_publish'] ? 0 : 1;
        
        $update_stmt = $conn->prepare("UPDATE blogs SET is_publish = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $new_status, $blog_id);
        $update_stmt->execute();
    }
}

header("Location: /RAW/user/dashboard.php");
exit();
?>
