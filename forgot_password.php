<?php
require_once 'auth.php';

$message = '';
$messageType = '';
$debugLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $result = generateResetToken($email);

    if ($result['success']) {
        $token = $result['token'];
        $message = "Reset link generated! (Check 'email' below)";
        $messageType = 'success';
        // For demo purposes, we show the link directly
        $debugLink = "reset_password.php?email=" . urlencode($email) . "&token=" . $token;
    } else {
        $message = $result['message'];
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Premium App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Recover Account</h2>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">
                Enter your email to receive a reset link.
            </p>

            <?php if ($message): ?>
                <div class="status-indicator status-<?= $messageType ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
                <?php if ($debugLink): ?>
                    <div
                        style="text-align: center; margin-top: 1rem; padding: 10px; background: rgba(0,0,0,0.3); border-radius: 8px;">
                        <small style="color: var(--text-secondary)">Demo Mode - Click to Reset:</small><br>
                        <a href="<?= htmlspecialchars($debugLink) ?>"
                            style="color: var(--accent-color); word-break: break-all;">Open Reset Link</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="you@example.com">
                </div>

                <button type="submit" class="btn">Send Reset Link</button>
            </form>

            <div class="auth-switch">
                <a href="login.php">Back to Login</a>
            </div>
        </div>
    </div>
</body>

</html>