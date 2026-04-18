<?php
include 'config/config.php';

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
    <title>News - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="news-section" style="padding: 4rem 0;">
        <div class="container">
            <h1 class="section-title">Latest News & Updates</h1>
            <p class="section-subtitle">Stay informed about upcoming events, announcements, and platform news.</p>

            <?php if (empty($news_items)): ?>
                <p style="margin-top: 1.5rem; color: #555;">No news items have been posted yet. Please check back soon.</p>
            <?php else: ?>
                <div class="news-grid" style="margin-top: 2rem;">
                    <?php foreach ($news_items as $item): ?>
                        <div class="news-card">
                            <?php if (!empty($item['image_url'])): ?>
                                <div class="news-image"><img src="<?php echo escape($item['image_url']); ?>" alt="<?php echo escape($item['title']); ?>" style="width:100%; height:200px; object-fit:cover;"></div>
                            <?php else: ?>
                                <div class="news-image">📰</div>
                            <?php endif; ?>
                            <div class="news-content">
                                <div class="news-date"><?php echo escape($item['category']); ?> · <?php echo escape(date('F j, Y', strtotime($item['created_at']))); ?></div>
                                <h3 class="news-title"><?php echo escape($item['title']); ?></h3>
                                <p class="news-excerpt"><?php echo escape(substr($item['content'], 0, 200)) . (strlen($item['content']) > 200 ? '...' : ''); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
