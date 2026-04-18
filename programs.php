<?php
include 'config/config.php';

$programs = query("SELECT * FROM programs ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Programs - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="programs-page">
        <div class="container">
            <h1 class="section-title">Our Programs</h1>
            <p class="section-subtitle">Making real difference in communities</p>

            <div class="program-tabs">
                <button class="tab-btn active" onclick="filterCategory('all')">All Programs</button>
                <button class="tab-btn" onclick="filterCategory('orphans')">👶 Orphan Support</button>
                <button class="tab-btn" onclick="filterCategory('disability')">♿ Disability Services</button>
                <button class="tab-btn" onclick="filterCategory('environment')">🌱 Environment</button>
                <button class="tab-btn" onclick="filterCategory('education')">📚 Education</button>
            </div>

            <div id="programsContainer" class="cards-grid">
                <?php 
                $categories = ['orphans' => '👶', 'disability' => '♿', 'environment' => '🌱', 'education' => '📚'];
                while($program = $programs->fetch_assoc()): 
                    $icon = $categories[$program['category']] ?? '';
                ?>
                <div class="card program-card" data-category="<?php echo $program['category']; ?>">
                    <div class="card-icon"><?php echo $icon; ?></div>
                    <div class="card-content">
                        <h3><?php echo escape($program['title']); ?></h3>
                        <p><?php echo escape($program['description']); ?></p>
                        <p style="margin-top: 1rem; color: var(--primary); font-weight: 600;">
                            <?php echo $program['beneficiaries']; ?> beneficiaries
                        </p>
                        <a href="donate.php?program=<?php echo $program['id']; ?>" class="btn btn-primary">Support This Program</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/filters.js"></script>
</body>
</html>