<?php
include_once __DIR__ . '/../config/db.php';

// Clear existing
$conn->query("SET FOREIGN_KEY_CHECKS = 0;");
$conn->query("TRUNCATE TABLE comments;");
$conn->query("TRUNCATE TABLE blogs;");
$conn->query("TRUNCATE TABLE users;");
$conn->query("SET FOREIGN_KEY_CHECKS = 1;");

// Create Admin
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (name, email, phone, password, role) VALUES ('Admin User', 'admin@example.com', '1234567890', '$admin_pass', 'admin')");

// Create Regular User
$user_pass = password_hash('user123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (name, email, phone, password, role) VALUES ('Regular User', 'user@example.com', '0987654321', '$user_pass', 'user')");

echo "Database seeded successfully!<br>";
echo "Admin: admin@example.com / admin123<br>";
echo "User: user@example.com / user123<br>";
?>
