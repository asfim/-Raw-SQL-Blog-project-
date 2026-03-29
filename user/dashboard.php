<?php
include_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /RAW/login.php");
    exit();
}

// Default user status is already handled in schema (role: user)
$user_id = $_SESSION['user_id'];

// Get user's blogs
$stmt = $conn->prepare("SELECT * FROM blogs WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$blogs = $stmt->get_result();
?>

<main class="container" style="padding: 4rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 800; margin-bottom: 0.5rem">Your Blog Dashboard</h1>
            <p style="color: var(--text-muted)">Manage and monitor your published content.</p>
        </div>
        <a href="/RAW/user/create-blog.php" class="btn-primary" style="padding: 1rem 1.5rem">
            <i class="fa-solid fa-plus" style="margin-right: 0.5rem"></i> Create New Blog
        </a>
    </div>

    <table class="dashboard-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($blogs->num_rows > 0): ?>
                <?php while ($blog = $blogs->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($blog['image'] ? '/RAW/uploads/' . $blog['image'] : 'https://placehold.co/600x400?text=No+Image') ?>" 
                                 style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px">
                        </td>
                        <td style="font-weight: 600"><?= htmlspecialchars($blog['title']) ?></td>
                        <td>
                            <?php if ($blog['is_publish']): ?>
                                <span style="background: #f0fdf4; color: #15803d; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 700">Published</span>
                            <?php else: ?>
                                <span style="background: #f1f5f9; color: #64748b; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 700">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.9rem"><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                        <td>
                            <div style="display: flex; gap: 0.75rem">
                                <a href="/RAW/blog-details.php?id=<?= $blog['id'] ?>" title="View" style="color: var(--secondary)"><i class="fa-solid fa-eye"></i></a>
                                <a href="/RAW/user/edit-blog.php?id=<?= $blog['id'] ?>" title="Edit" style="color: var(--primary)"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="/RAW/user/toggle-publish.php?id=<?= $blog['id'] ?>" 
                                   title="<?= $blog['is_publish'] ? 'Unpublish' : 'Publish' ?>" 
                                   style="color: <?= $blog['is_publish'] ? '#ef4444' : '#10b981' ?>">
                                    <i class="fa-solid fa-<?= $blog['is_publish'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                                </a>
                                <a href="/RAW/user/delete-blog.php?id=<?= $blog['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this blog?')"
                                   title="Delete" style="color: #ef4444"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted)">
                        You haven't created any blogs yet. <a href="/RAW/user/create-blog.php" style="color: var(--primary); font-weight: 600">Start writing?</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
