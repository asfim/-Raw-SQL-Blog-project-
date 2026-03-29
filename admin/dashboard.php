<?php
include_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /RAW/login.php");
    exit();
}

// Get system stats
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_blogs = $conn->query("SELECT COUNT(*) as count FROM blogs")->fetch_assoc()['count'];
$total_published = $conn->query("SELECT COUNT(*) as count FROM blogs WHERE is_publish = 1")->fetch_assoc()['count'];

// Get all blogs with user info
$stmt = $conn->query("SELECT blogs.*, users.name as author_name FROM blogs 
                      JOIN users ON blogs.user_id = users.id 
                      ORDER BY blogs.created_at DESC");
$blogs = $stmt;
?>

<main class="container" style="padding: 4rem 0;">
    <div style="margin-bottom: 3rem">
        <h1 style="font-size: 2.25rem; font-weight: 800; margin-bottom: 0.5rem">Administrative Control Center</h1>
        <p style="color: var(--text-muted)">Overview of all users, blogs, and system analytics.</p>
    </div>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 4rem">
        <div style="background: #fff; padding: 2rem; border-radius: 1.25rem; border: 1px solid var(--border); text-align: center">
            <h3 style="font-size: 2.5rem; font-weight: 800; color: var(--primary)"><?= $total_users ?></h3>
            <p style="color: var(--text-muted); font-weight: 600">Total Members</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 1.25rem; border: 1px solid var(--border); text-align: center">
            <h3 style="font-size: 2.5rem; font-weight: 800; color: var(--primary)"><?= $total_blogs ?></h3>
            <p style="color: var(--text-muted); font-weight: 600">Total Publications</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 1.25rem; border: 1px solid var(--border); text-align: center">
            <h3 style="font-size: 2.5rem; font-weight: 800; color: #10b981"><?= $total_published ?></h3>
            <p style="color: var(--text-muted); font-weight: 600">Published Content</p>
        </div>
    </div>

    <!-- Management Table -->
    <div style="background: #fff; border-radius: 1.5rem; border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow)">
        <div style="padding: 1.5rem 2rem; background: #f8fafc; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center">
            <h3 style="font-weight: 700">Content Management</h3>
            <span style="font-size: 0.875rem; color: var(--text-muted)">Displaying all user-generated blogs</span>
        </div>
        
        <table style="width: 100%; border-collapse: collapse">
            <thead style="background: #f8fafc">
                <tr>
                    <th style="padding: 1.25rem 2rem; text-align: left; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem">Author</th>
                    <th style="padding: 1.25rem 2rem; text-align: left; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem">Title</th>
                    <th style="padding: 1.25rem 2rem; text-align: left; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem">Status</th>
                    <th style="padding: 1.25rem 2rem; text-align: left; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem">Date</th>
                    <th style="padding: 1.25rem 2rem; text-align: center; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($blog = $blogs->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid var(--border)">
                        <td style="padding: 1.25rem 2rem; font-weight: 600"><?= htmlspecialchars($blog['author_name']) ?></td>
                        <td style="padding: 1.25rem 2rem"><?= htmlspecialchars($blog['title']) ?></td>
                        <td style="padding: 1.25rem 2rem">
                            <?php if ($blog['is_publish']): ?>
                                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 700">Published</span>
                            <?php else: ?>
                                <span style="background: #f1f5f9; color: #475569; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 700">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1.25rem 2rem; color: var(--text-muted); font-size: 0.875rem"><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                        <td style="padding: 1.25rem 2rem; text-align: center">
                            <div style="display: flex; gap: 1rem; justify-content: center">
                                <a href="/RAW/blog-details.php?id=<?= $blog['id'] ?>" style="color: var(--secondary)"><i class="fa-solid fa-eye"></i></a>
                                <a href="/RAW/admin/delete-blog.php?id=<?= $blog['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this blog?')"
                                   style="color: #ef4444"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
