<?php
include '../config/config.php';
require_admin();

$stats = query("SELECT * FROM statistics LIMIT 1")->fetch_assoc();
$donations_count = query("SELECT COUNT(*) as count FROM donations")->fetch_assoc()['count'];
$volunteers_count = query("SELECT COUNT(*) as count FROM volunteers")->fetch_assoc()['count'];
$program_count = query("SELECT COUNT(*) as count FROM programs")->fetch_assoc()['count'];
$news_count = query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'];
$admin_name = escape($_SESSION['username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <section class="donate-page" style="padding: 3rem 0; background: #f7f8fb;">
        <div class="container" style="max-width: 960px;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
                <div>
                    <h1 class="section-title">Admin Dashboard</h1>
                    <p class="section-subtitle">Welcome back, <?php echo $admin_name; ?>. This area is restricted to administrators only.</p>
                </div>
                <div>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>

            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($donations_count); ?></div>
                    <div class="stat-label">Donations Received</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($volunteers_count); ?></div>
                    <div class="stat-label">Approved Volunteers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($program_count); ?></div>
                    <div class="stat-label">Active Programs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($news_count); ?></div>
                    <div class="stat-label">News Items</div>
                </div>
            </div>

            <div style="margin-top: 2rem; padding: 1.5rem; background: #ffffff; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
                    <h2 style="margin: 0;">Admin Actions</h2>
                    <a href="news.php" class="btn btn-primary">Manage News</a>
                </div>
                <ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 0.75rem;">
                    <li style="background: #f8fbff; border-radius: 16px; padding: 1rem;">Review donations and donor records in the database.</li>
                    <li style="background: #f8fbff; border-radius: 16px; padding: 1rem;">Manage volunteers, programs, and contact inquiries.</li>
                    <li style="background: #f8fbff; border-radius: 16px; padding: 1rem;">Update website content and organization statistics.</li>
                </ul>
            </div>
        </div>
    </section>
</body>
</html>
