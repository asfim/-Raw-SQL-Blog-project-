<?php
session_start();
include_once __DIR__ . '/../config/db.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gravitas Blog | Premium Content Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/RAW/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-content">
        <a href="/RAW/" class="logo">GRAVITAS.</a>
        <div class="nav-links">
            <a href="/RAW/">Home</a>
            <?php if ($user): ?>
                <a href="/RAW/user/dashboard.php">Dashboard</a>
                <a href="/RAW/user/create-blog.php">Create Blog</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="/RAW/admin/dashboard.php" style="color: var(--primary)">Admin Panel</a>
                <?php endif; ?>
                <span style="font-weight: 600; font-size: 0.9rem; color: var(--text-muted)">Hi, <?= htmlspecialchars($user['name']) ?></span>
                <a href="/RAW/logout.php" class="btn-primary" style="background: var(--bg-dark)">Logout</a>
            <?php else: ?>
                <a href="/RAW/login.php">Login</a>
                <a href="/RAW/register.php" class="btn-primary">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
