<?php
include_once __DIR__ . '/includes/header.php';

$blog_id = $_GET['id'] ?? null;
if (!$blog_id) {
    header("Location: /RAW/");
    exit();
}

// Get blog details
$stmt = $conn->prepare("SELECT blogs.*, users.name as author_name, users.id as author_id FROM blogs 
                      JOIN users ON blogs.user_id = users.id 
                      WHERE blogs.id = ?");
$stmt->bind_param("i", $blog_id);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();

if (!$blog || (!$blog['is_publish'] && (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $blog['author_id']))) {
    echo "<p style='padding: 100px; text-align: center; font-size: 1.5rem'>Blog not found or unavailable.</p>";
    exit();
}

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $comment_text = $_POST['comment'] ?? '';
    if (!empty($comment_text)) {
        $user_id = $_SESSION['user_id'];
        $insert_cm = $conn->prepare("INSERT INTO comments (blog_id, user_id, comment) VALUES (?, ?, ?)");
        $insert_cm->bind_param("iis", $blog_id, $user_id, $comment_text);
        if ($insert_cm->execute()) {
            header("Location: /RAW/blog-details.php?id=" . $blog_id . "#comments");
            exit();
        }
    }
}

// Get comments
$cm_stmt = $conn->prepare("SELECT comments.*, users.name as user_name FROM comments 
                        JOIN users ON comments.user_id = users.id 
                        WHERE comments.blog_id = ? 
                        ORDER BY comments.created_at DESC");
$cm_stmt->bind_param("i", $blog_id);
$cm_stmt->execute();
$comments = $cm_stmt->get_result();
?>

<main class="container" style="padding: 5rem 0; max-width: 900px">
    <article>
        <header style="text-align: center; margin-bottom: 4rem">
            <span class="blog-tag">ARTICLE</span>
            <h1 style="font-size: 3.5rem; font-weight: 800; line-height: 1.2; margin: 2rem 0; color: var(--text-dark)"><?= htmlspecialchars($blog['title']) ?></h1>
            <div style="display: flex; align-items: center; justify-content: center; gap: 1rem">
                <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.25rem; font-weight: 700">
                    <?= strtoupper(substr($blog['author_name'], 0, 1)) ?>
                </div>
                <div style="text-align: left">
                    <p style="font-weight: 700; color: var(--text-dark)"><?= htmlspecialchars($blog['author_name']) ?></p>
                    <p style="font-size: 0.875rem; color: var(--text-muted)"><?= date('F d, Y', strtotime($blog['created_at'])) ?> &bull; 5 min read</p>
                </div>
            </div>
        </header>

        <img src="<?= htmlspecialchars($blog['image'] ? '/RAW/uploads/' . $blog['image'] : 'https://placehold.co/1200x600?text=Featured+Image') ?>" 
             alt="Blog Banner" style="width: 100%; height: 500px; object-fit: cover; border-radius: 2rem; margin-bottom: 4rem; box-shadow: var(--shadow)">

        <section style="font-size: 1.25rem; line-height: 1.8; color: #334155; margin-bottom: 5rem">
            <p style="font-weight: 600; color: var(--text-dark); margin-bottom: 2rem"><?= nl2br(htmlspecialchars($blog['short_description'])) ?></p>
            <div style="color: var(--text-dark)">
                <?= nl2br(htmlspecialchars($blog['long_description'])) ?>
            </div>
        </section>

        <hr style="border: 0; border-top: 1px solid var(--border); margin-bottom: 4rem">

        <!-- Comments Section -->
        <section id="comments">
            <h3 style="font-size: 1.875rem; font-weight: 800; margin-bottom: 2.5rem; display: flex; align-items: center; gap: 1rem">
                Responses <span style="font-size: 1.125rem; color: var(--primary); background: #eef2ff; padding: 0.25rem 0.75rem; border-radius: 100px"><?= $comments->num_rows ?></span>
            </h3>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form action="" method="POST" style="margin-bottom: 4rem; position: relative">
                    <textarea name="comment" class="form-control" rows="4" placeholder="What are your thoughts?" required style="padding: 1.5rem; border-radius: 1rem; border: 2px solid #e2e8f0; font-size: 1.1rem"></textarea>
                    <button type="submit" class="btn-primary" style="margin-top: 1rem; padding: 1rem 2rem; border-radius: 1rem; font-weight: 700; background: var(--primary)">Respond</button>
                </form>
            <?php else: ?>
                <div style="padding: 2rem; background: #f8fafc; border: 1px dashed var(--border); border-radius: 1rem; text-align: center; margin-bottom: 4rem">
                    <p style="color: var(--text-muted)">Please <a href="/RAW/login.php" style="color: var(--primary); font-weight: 700">login</a> to join the conversation.</p>
                </div>
            <?php endif; ?>

            <div style="display: flex; flex-direction: column; gap: 2.5rem">
                <?php if ($comments->num_rows > 0): ?>
                    <?php while ($cm = $comments->fetch_assoc()): ?>
                        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 2rem">
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem">
                                <div style="width: 35px; height: 35px; background: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.875rem; font-weight: 700">
                                    <?= strtoupper(substr($cm['user_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p style="font-weight: 700; color: var(--text-dark); font-size: 0.95rem"><?= htmlspecialchars($cm['user_name']) ?></p>
                                    <p style="font-size: 0.8rem; color: var(--text-muted)"><?= date('M d, Y', strtotime($cm['created_at'])) ?></p>
                                </div>
                            </div>
                            <p style="font-size: 1.1rem; line-height: 1.6; color: #475569"><?= nl2br(htmlspecialchars($cm['comment'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem 0">No responses yet. Be the first to start the conversation!</p>
                <?php endif; ?>
            </div>
        </section>
    </article>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
