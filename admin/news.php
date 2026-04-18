<?php
include '../config/config.php';
require_admin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? 'Upcoming');
    $image_url = trim($_POST['image_url'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Please enter both a title and content for the news item.';
    } else {
        execute('INSERT INTO news (title, content, category, image_url) VALUES (?, ?, ?, ?)', [$title, $content, $category, $image_url]);
        $message = 'News item posted successfully.';
    }
}

$news_result = query('SELECT * FROM news ORDER BY created_at DESC');
$news_items = [];
if ($news_result) {
    while ($row = $news_result->fetch_assoc()) {
        $news_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <section class="donate-page" style="padding: 3rem 0; background: #f7f8fb;">
        <div class="container" style="max-width: 960px;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
                <div>
                    <h1 class="section-title">Manage News</h1>
                    <p class="section-subtitle">Create upcoming news items and announcements for your platform.</p>
                </div>
                <div>
                    <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
                </div>
            </div>

            <?php if ($error): ?>
                <div style="background: #ffe5e5; color: #9b1c1c; padding: 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div style="background: #e6ffed; color: #1d5f2b; padding: 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                    <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <div style="background: #ffffff; border-radius: 24px; padding: 2rem; box-shadow: 0 20px 50px rgba(0,0,0,0.05); margin-bottom: 2rem;">
                <form action="news.php" method="POST" style="display: grid; gap: 1rem;">
                    <div class="form-group">
                        <label>News Title</label>
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="Upcoming">Upcoming</option>
                            <option value="Announcement">Announcement</option>
                            <option value="Update">Update</option>
                            <option value="Event">Event</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Image URL (optional)</label>
                        <input type="text" name="image_url" placeholder="https://example.com/image.jpg">
                    </div>

                    <div class="form-group">
                        <label>News Content</label>
                        <textarea name="content" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Publish News</button>
                </form>
            </div>

            <div style="background: #ffffff; border-radius: 24px; padding: 2rem; box-shadow: 0 20px 50px rgba(0,0,0,0.05);">
                <h2 style="margin-bottom: 1rem;">Published News</h2>
                <?php if (empty($news_items)): ?>
                    <p>No news posts are available yet. Add a new item to share updates.</p>
                <?php else: ?>
                    <div class="news-grid">
                        <?php foreach ($news_items as $item): ?>
                            <div class="news-card">
                                <div class="news-image"><?php echo $item['image_url'] ? '<img src="' . escape($item['image_url']) . '" alt="News image" style="width:100%; height:200px; object-fit:cover;">' : '<span>📰</span>'; ?></div>
                                <div class="news-content">
                                    <div class="news-date"><?php echo escape($item['category']); ?> · <?php echo escape(date('F j, Y', strtotime($item['created_at']))); ?></div>
                                    <h3 class="news-title"><?php echo escape($item['title']); ?></h3>
                                    <p class="news-excerpt"><?php echo escape(substr($item['content'], 0, 180)) . (strlen($item['content']) > 180 ? '...' : ''); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>
</html>
