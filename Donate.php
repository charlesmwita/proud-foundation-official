<?php
include 'config/config.php';

$program_id = isset($_GET['program']) ? intval($_GET['program']) : '';
$recent_donors = query("SELECT donor_name, amount, created_at FROM donations WHERE is_anonymous=0 ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="donate-page">
        <div class="container">
            <h1 class="section-title">Make a Donation</h1>
            <p class="section-subtitle">Your generosity directly impacts lives</p>

            <div class="donate-container">
                <form action="api/process-donation.php" method="POST" id="donationForm" class="donation-form">
                    <!-- Donation Type -->
                    <div class="form-group">
                        <label>Donation Type</label>
                        <div class="form-row">
                            <label class="form-check">
                                <input type="radio" name="type" value="one-time" checked>
                                <span>One-Time Donation</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="type" value="monthly">
                                <span>Monthly Giving</span>
                            </label>
                        </div>
                    </div>

                    <!-- Amount Selection -->
                    <div class="form-group">
                        <label class="amount-label">Amount (TZS)</label>
                        <div class="donation-options">
                            <label class="donation-btn active">
                                <input type="radio" name="amount" value="10000" checked>
                                <span>TZS 10,000</span>
                            </label>
                            <label class="donation-btn">
                                <input type="radio" name="amount" value="25000">
                                <span>TZS 25,000</span>
                            </label>
                            <label class="donation-btn">
                                <input type="radio" name="amount" value="50000">
                                <span>TZS 50,000</span>
                            </label>
                            <label class="donation-btn">
                                <input type="radio" name="amount" value="100000">
                                <span>TZS 100,000</span>
                            </label>
                        </div>
                    </div>

                    <!-- Custom Amount -->
                    <div class="form-group">
                        <label>Custom Amount (optional)</label>
                        <input type="number" name="custom_amount" placeholder="Enter amount in TZS" min="1">
                    </div>

                    <!-- Donor Information -->
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone">
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="">Select payment method</option>
                            <option value="mpesa">M-Pesa</option>
                            <option value="tigo_pesa">Tigo Pesa 11567</option>
                            <option value="airtel_money">Airtel Money</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                        <small class="form-note">Use local Tanzanian payment methods for the fastest processing.</small>
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label>Message (optional)</label>
                        <textarea name="message" rows="3" placeholder="Share why you're supporting us..."></textarea>
                    </div>

                    <!-- Anonymous -->
                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="is_anonymous">
                            <span>Keep my donation anonymous</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Complete Donation</button>
                </form>

                <!-- Impact Section -->
                <div class="impact-section">
                    <h3>Your Impact</h3>
                    <div class="impact-grid">
                        <div class="impact-card">
                            <p class="impact-amount">TZS 10,000</p>
                            <p>Feeds one child for a week</p>
                        </div>
                        <div class="impact-card">
                            <p class="impact-amount">TZS 25,000</p>
                            <p>School supplies for 5 students</p>
                        </div>
                        <div class="impact-card">
                            <p class="impact-amount">TZS 50,000</p>
                            <p>Plants 50 trees</p>
                        </div>
                        <div class="impact-card">
                            <p class="impact-amount">TZS 100,000</p>
                            <p>Medical care for 20 beneficiaries</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Donors -->
            <div class="recent-donors">
                <h3>Recent Donors</h3>
                <div class="donors-list">
                    <?php while($donor = $recent_donors->fetch_assoc()): ?>
                    <div class="donor-item">
                        <p><strong><?php echo escape($donor['donor_name']); ?></strong> donated <?php echo number_format($donor['amount']); ?></p>
                        <small><?php echo date('M d, Y', strtotime($donor['created_at'])); ?></small>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/donation.js"></script>
</body>
</html>