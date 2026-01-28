<?php
require_once 'auth.php';

$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // In POST, we capture email/token from hidden fields or query params if preserved
    $email = $_POST['email'] ?? $email;
    $token = $_POST['token'] ?? $token;

    if ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match";
        $messageType = 'error';
    } else {
        $result = resetPassword($email, $token, $newPassword);
        if ($result['success']) {
            $message = "Password updated! Redirecting...";
            $messageType = 'success';
            header("refresh:2;url=login.php");
        } else {
            $message = $result['message'];
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Premium App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Set New Password</h2>

            <?php if ($message): ?>
                <div class="status-indicator status-<?= $messageType ?>" style="margin-bottom: 1rem;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="••••••••">
                </div>

                <button type="submit" class="btn">Update Password</button>
            </form>
        </div>
    </div>
</body>

</html>