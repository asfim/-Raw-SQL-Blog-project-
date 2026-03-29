<?php
include_once __DIR__ . '/includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: /RAW/user/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                header("Location: /RAW/user/dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
    }
}
?>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2 style="font-size: 1.875rem; font-weight: 800; margin-bottom: 2rem; color: var(--text-dark); text-align: center">Welcome Back</h2>
        
        <?php if ($error): ?>
            <div style="background: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; padding: 0.875rem; font-size: 1rem">Sign In</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.9rem">
            Don't have an account? <a href="/RAW/register.php" style="color: var(--primary); text-decoration: none; font-weight: 600">Register here</a>
        </p>
    </div>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
