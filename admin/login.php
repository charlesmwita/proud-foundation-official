<?php
include '../config/config.php';

if (isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $result = query('SELECT id, username, password, role FROM admin_users WHERE username = ? LIMIT 1', [$username]);
        $user = $result ? $result->fetch_assoc() : null;

        if ($user && password_verify($password, $user['password']) && $user['role'] === 'admin') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        }

        $error = 'Invalid login credentials or access denied.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - PROUD FOUNDATION</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <section class="donate-page" style="padding: 5rem 0;">
        <div class="container" style="max-width: 520px;">
            <div class="donation-form" style="padding: 3rem;">
                <h1 class="section-title">Admin Login</h1>
                <p class="section-subtitle">Only authorized admins can access this area.</p>

                <?php if ($error): ?>
                    <div style="background: #ffe5e5; color: #9b1c1c; padding: 1rem; border-radius: 12px; margin-bottom: 1.25rem;">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" style="display: grid; gap: 1rem;">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
                </form>

                <p style="margin-top: 1.5rem; color: var(--muted);">Admin login is separate from donor and volunteer access.</p>
                <p style="color: var(--muted);">If you are not an admin, please return to the public site.</p>
            </div>
        </div>
    </section>
</body>
</html>
