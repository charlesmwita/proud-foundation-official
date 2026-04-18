<?php
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="gallery-page">
        <div class="container">
            <h1 class="section-title">Photo Gallery</h1>
            <p class="section-subtitle">See the impact of our work</p>

            <p class="section-subtitle">Our photo gallery highlights events and work from our Instagram page since we began in 2024. Visit @proudfoundatin for the full collection of event photos.</p>

            <div class="instagram-gallery">
                <div class="gallery-card">
                    <h3>UMRA</h3>
                    <p>Event and support photos from UMRA orphanage center in Dar es Salaam.</p>
                </div>
                <div class="gallery-card">
                    <h3>BABIWA</h3>
                    <p>Community outreach and moments from the BABIWA orphanage.</p>
                </div>
                <div class="gallery-card">
                    <h3>WATOTO WETU</h3>
                    <p>Highlights from our activities at WATOTO WETU center.</p>
                </div>
                <div class="gallery-card">
                    <h3>CHAKUWAMA</h3>
                    <p>Photos documenting the Chakuwama orphanage and events.</p>
                </div>
                <div class="gallery-card">
                    <h3>TUYATA</h3>
                    <p>Updates and event stories from TUYATA orphanage center.</p>
                </div>
            </div>

            <div class="gallery-action">
                <p>All our event photos are posted on Instagram. Follow us for the latest gallery updates.</p>
                <a href="https://www.instagram.com/proudfoundatin" target="_blank" rel="noopener" class="btn btn-primary">Visit Instagram</a>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()">×</button>
        <div class="lightbox-content">
            <div class="lightbox-image">📸</div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="js/gallery.js"></script>
</body>
</html>