<?php
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="volunteer-page">
        <div class="container">
            <h1 class="section-title">Join Our Volunteer Team</h1>
            <p class="section-subtitle">Make a direct difference in your community</p>

            <!-- Opportunities -->
            <div class="opportunities-grid">
                <div class="opportunity-card">
                    <div class="opp-icon">🎓</div>
                    <h4>Education Tutor</h4>
                    <p>Teach subjects or provide mentoring to students from underprivileged backgrounds.</p>
                    <p class="opp-schedule">Flexible schedule</p>
                </div>
                <div class="opportunity-card">
                    <div class="opp-icon">🌱</div>
                    <h4>Environmental Volunteer</h4>
                    <p>Join tree-planting drives and habitat restoration projects.</p>
                    <p class="opp-schedule">Weekends</p>
                </div>
                <div class="opportunity-card">
                    <div class="opp-icon">💪</div>
                    <h4>Rehabilitation Support</h4>
                    <p>Assist in therapy sessions and support disabled individuals.</p>
                    <p class="opp-schedule">Part-time</p>
                </div>
                <div class="opportunity-card">
                    <div class="opp-icon">❤️</div>
                    <h4>Childcare Volunteer</h4>
                    <p>Provide care, mentoring, and emotional support to orphaned children.</p>
                    <p class="opp-schedule">Flexible</p>
                </div>
            </div>

            <!-- Registration Form -->
            <h3 style="text-align: center; margin: 3rem 0 1.5rem;">Register as a Volunteer</h3>
            <form action="api/register-volunteer.php" method="POST" class="volunteer-form">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="tel" name="phone" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Skills (select all that apply)</label>
                    <div class="skills-grid">
                        <label class="form-check">
                            <input type="checkbox" name="skills" value="teaching">
                            <span>Teaching</span>
                        </label>
                        <label class="form-check">
                            <input type="checkbox" name="skills" value="counseling">
                            <span>Counseling</span>
                        </label>
                        <label class="form-check">
                            <input type="checkbox" name="skills" value="healthcare">
                            <span>Healthcare</span>
                        </label>
                        <label class="form-check">
                            <input type="checkbox" name="skills" value="technology">
                            <span>Technology</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Availability *</label>
                    <select name="availability" required>
                        <option value="">Select availability</option>
                        <option value="full-time">Full-time</option>
                        <option value="part-time">Part-time</option>
                        <option value="weekends">Weekends only</option>
                        <option value="flexible">Flexible/As needed</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tell us about your volunteer experience</label>
                    <textarea name="experience" rows="4" placeholder="What motivates you to volunteer?"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Register</button>
            </form>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>