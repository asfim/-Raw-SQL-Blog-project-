<?php
include_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /RAW/login.php");
    exit();
}

$error = '';
$success = '';
$blog_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$blog_id) {
    header("Location: /RAW/user/dashboard.php");
    exit();
}

// Get existing blog details
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $blog_id, $user_id);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();

if (!$blog) {
    echo "<p style='padding: 50px; text-align: center'>Blog not found or unauthorized access.</p>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $short_desc = $_POST['short_description'] ?? '';
    $long_desc = $_POST['long_description'] ?? '';
    $is_publish = isset($_POST['is_publish']) ? 1 : 0;

    if (empty($title) || empty($short_desc) || empty($long_desc)) {
        $error = "All text fields are required.";
    } else {
        $image_name = $blog['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image_name = time() . '_' . $_FILES['image']['name'];
            $target_dir = __DIR__ . '/../uploads/';
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name);
        }

        $stmt = $conn->prepare("UPDATE blogs SET title = ?, short_description = ?, long_description = ?, image = ?, is_publish = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssssiii", $title, $short_desc, $long_desc, $image_name, $is_publish, $blog_id, $user_id);

        if ($stmt->execute()) {
            $success = "Blog updated successfully!";
            header("refresh:2;url=/RAW/user/dashboard.php");
        } else {
            $error = "Error updating blog: " . $conn->error;
        }
    }
}
?>

<main class="container" style="padding: 4rem 0;">
    <div style="max-width: 800px; margin: 0 auto">
        <h2 style="font-size: 2.25rem; font-weight: 800; margin-bottom: 2rem; color: var(--text-dark)">Refine Your Content</h2>

        <?php if ($error): ?>
            <div style="background: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: #f0fdf4; border: 1px solid #dcfce7; color: #15803d; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" style="background: #fff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid var(--border); box-shadow: var(--shadow)">
            <div class="form-group">
                <label class="form-label">Blog Title</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($blog['title']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Short Description</label>
                <textarea name="short_description" class="form-control" rows="3" required><?= htmlspecialchars($blog['short_description']) ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Long Description (Content)</label>
                <textarea name="long_description" class="form-control" rows="10" required><?= htmlspecialchars($blog['long_description']) ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Featured Image (Leave blank to keep current)</label>
                <?php if ($blog['image']): ?>
                    <p style="margin-bottom: 0.5rem; font-size: 0.8rem; color: var(--primary)">Current image: <?= htmlspecialchars($blog['image']) ?></p>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.75rem; padding: 1.5rem; background: #f8fafc; border-radius: 8px; border: 1px solid var(--border)">
                <input type="checkbox" name="is_publish" id="is_publish" value="1" <?= $blog['is_publish'] ? 'checked' : '' ?> style="width: 1.25rem; height: 1.25rem; cursor: pointer">
                <label for="is_publish" style="font-weight: 600; cursor: pointer; color: var(--text-dark)">Keep Published?</label>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem">
                <button type="submit" class="btn-primary" style="flex: 1; padding: 1rem">
                    <i class="fa-solid fa-cloud-arrow-up" style="margin-right: 0.5rem"></i> Update Blog
                </button>
                <a href="/RAW/user/dashboard.php" class="btn-primary" style="background: var(--bg-light); border: 1px solid var(--border); color: var(--text-dark) !important; flex: 1; text-align: center; padding: 1rem">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
