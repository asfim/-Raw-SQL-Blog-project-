<?php
include_once __DIR__ . '/includes/header.php';

// Get all published blogs
$query = "SELECT blogs.*, users.name as author_name FROM blogs 
          JOIN users ON blogs.user_id = users.id 
          WHERE blogs.is_publish = 1 
          ORDER BY blogs.created_at DESC";
$blogs = $conn->query($query);
?>

<div class="hero">
    <div class="container">
        <h1>Unleash Your Creativity with <br> Gravitas Platform</h1>
        <p>Explore ideas, learn from experts, and share your own unique perspective with a global community of readers.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/RAW/register.php" class="btn-primary" style="padding: 1.25rem 2.5rem; font-size: 1.1rem">Join our community</a>
        <?php endif; ?>
    </div>
</div>

<main class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem">
        <h2 style="font-size: 2rem; font-weight: 800; color: var(--text-dark)">Latest Publications</h2>
        <div style="display: flex; gap: 1rem">
            <button class="btn-primary" style="background: var(--bg-light); border: 1px solid var(--border); color: var(--text-dark) !important; padding: 0.5rem 1rem">All Topics</button>
            <button class="btn-primary" style="background: var(--bg-light); border: 1px solid var(--border); color: var(--text-dark) !important; padding: 0.5rem 1rem">Design</button>
            <button class="btn-primary" style="background: var(--bg-light); border: 1px solid var(--border); color: var(--text-dark) !important; padding: 0.5rem 1rem">Technology</button>
        </div>
    </div>

    <div class="blog-grid">
        <?php if ($blogs && $blogs->num_rows > 0): ?>
            <?php while ($blog = $blogs->fetch_assoc()): ?>
                <article class="blog-card">
                    <a href="/RAW/blog-details.php?id=<?= $blog['id'] ?>" style="text-decoration: none; color: inherit;">
                        <img src="<?= htmlspecialchars($blog['image'] ? '/RAW/uploads/' . $blog['image'] : 'https://placehold.co/600x400?text=Blog+Image') ?>" alt="Blog Thumbnail" class="blog-img">
                        <div class="blog-content">
                            <span class="blog-tag">Article</span>
                            <h3 class="blog-title"><?= htmlspecialchars($blog['title']) ?></h3>
                            <p class="blog-description"><?= htmlspecialchars(substr($blog['short_description'], 0, 120)) ?>...</p>
                            
                            <hr style="border: 0; border-top: 1px solid var(--border); margin: 1.5rem 0">
                            
                            <div class="blog-footer">
                                <div class="author-info">
                                    <div style="width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700">
                                        <?= strtoupper(substr($blog['author_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="author-name"><?= htmlspecialchars($blog['author_name']) ?></p>
                                        <p style="font-size: 0.75rem; color: var(--text-muted)"><?= date('M d, Y', strtotime($blog['created_at'])) ?></p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrow-right-long" style="color: var(--primary)"></i>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 5rem 0;">
                <p style="font-size: 1.25rem; color: var(--text-muted)">No blogs published yet. Be the first to share something!</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
