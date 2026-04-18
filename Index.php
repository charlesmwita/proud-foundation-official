<?php
include 'config/config.php';

// Get statistics
$stats = query("SELECT * FROM statistics LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROUD FOUNDATION - Making a Difference</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero hero-image">
        <div class="container">
            <h1>Helping is our priority</h1>
            <p>PROUD FOUNDATION we have managed supports over 600 vulnerable children through education, care, and sustainable community programs.</p>
            <div class="hero-buttons">
                <a href="donate.php" class="btn btn-primary">Donate Now</a>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <h2 class="section-title">Our Impact</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">600+</div>
                    <div class="stat-label">Orphans Supported</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['trees_planted']); ?>+</div>
                    <div class="stat-label">Trees Planted</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['students_educated']); ?>+</div>
                    <div class="stat-label">Students Educated</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['disabled_assisted']); ?>+</div>
                    <div class="stat-label">Disabled Assisted</div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>