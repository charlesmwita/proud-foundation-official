<?php
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="contact-page">
        <div class="container">
            <h1 class="section-title">Contact Us</h1>
            <p class="section-subtitle">Get in touch with our team</p>

            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <h3>Send us a Message</h3>
                    <form action="api/send-contact.php" method="POST">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" required>
                        </div>

                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>Subject *</label>
                            <input type="text" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label>Message *</label>
                            <textarea name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-section">
                    <h3>Contact Information</h3>
                    
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div>
                            <h4>Location</h4>
                            <p>Dar es Salaam, Tanzania</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <div>
                            <h4>Phone</h4>
                            <p>+255 620 143 878<br>+255 653 046 041</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">✉️</span>
                        <div>
                            <h4>Email</h4>
                            <p>proudfoundation23@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">🕒</span>
                        <div>
                            <h4>Office Hours</h4>
                            <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <h4 style="margin-top: 2rem;">Follow Us</h4>
                    <div class="social-links">
                        <a href="https://www.instagram.com/proudfoundatin" target="_blank" rel="noopener" class="social-btn">Instagram</a>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq-section">
                <h3>Frequently Asked Questions</h3>
                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-question">How do donations reach beneficiaries?</button>
                        <div class="faq-answer">
                            <p>All donations are tracked and 85% goes directly to programs. We provide transparency reports quarterly.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">Can I volunteer remotely?</button>
                        <div class="faq-answer">
                            <p>Yes! We have remote opportunities in technology, social media, and content creation. Contact us for details.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">How can I partner with PROUD Foundation?</button>
                        <div class="faq-answer">
                            <p>We welcome corporate partnerships, sponsorships, and collaborations. Email partnerships@proudfoundation.org</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">Is PROUD Foundation registered?</button>
                        <div class="faq-answer">
                            <p>Yes, we are registered as a non-profit organization (NGO) with full transparency and accountability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/contact.js"></script>
</body>
</html>