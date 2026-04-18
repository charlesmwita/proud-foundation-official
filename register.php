<?php
include 'config/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $existing = query('SELECT id FROM users WHERE email = ? LIMIT 1', [$email]);
        if ($existing && $existing->num_rows > 0) {
            $error = 'This email is already registered. Please use a different email.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
            if (!$stmt) {
                die('Database error: ' . $conn->error);
            }
            $stmt->bind_param('sss', $full_name, $email, $hash);
            if ($stmt->execute()) {
                $success = 'Account created successfully. You can now explore our programs and support the community.';
            } else {
                $error = 'Unable to create account. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Free - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="donate-page" style="padding: 5rem 0; background: #f7f8fb;">
        <div class="container" style="max-width: 520px;">
            <div class="donation-form" style="padding: 3rem; background: #ffffff; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.06);">
                <h1 class="section-title">Create a Free Account</h1>
                <p class="section-subtitle">Register quickly to explore our programs and support the community.</p>

                <?php if ($error): ?>
                    <div style="background: #ffe5e5; color: #9b1c1c; padding: 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div style="background: #e6f7ed; color: #1d5d3f; padding: 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                        <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" style="display: grid; gap: 1rem;">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                </form>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
