<?php
session_start();

define('USER_DB', __DIR__ . '/data/users.json');

function getUsers()
{
    if (!file_exists(USER_DB)) {
        return [];
    }
    $json = file_get_contents(USER_DB);
    return json_decode($json, true) ?? [];
}

function saveUsers($users)
{
    file_put_contents(USER_DB, json_encode($users, JSON_PRETTY_PRINT));
}

function registerUser($name, $email, $password)
{
    $users = getUsers();

    // Check if email exists
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
    }

    $newUser = [
        'id' => uniqid(),
        'name' => htmlspecialchars($name),
        'email' => filter_var($email, FILTER_SANITIZE_EMAIL),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ];

    $users[] = $newUser;
    saveUsers($users);

    return ['success' => true, 'message' => 'Registration successful'];
}

function loginUser($email, $password)
{
    $users = getUsers();

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                return ['success' => true, 'message' => 'Login successful'];
            }
        }
    }

    return ['success' => false, 'message' => 'Invalid email or password'];
}

function generateResetToken($email)
{
    $users = getUsers();
    foreach ($users as &$user) {
        if ($user['email'] === $email) {
            $token = bin2hex(random_bytes(16));
            $user['reset_token'] = $token;
            $user['reset_expires'] = time() + 3600; // 1 hour
            saveUsers($users);

            // In a real app, send this via email.
            // Returning it here to display it for demo purposes.
            return ['success' => true, 'token' => $token];
        }
    }
    return ['success' => false, 'message' => 'Email not found'];
}

function resetPassword($email, $token, $newPassword)
{
    $users = getUsers();
    foreach ($users as &$user) {
        if ($user['email'] === $email) {
            if (isset($user['reset_token']) && $user['reset_token'] === $token) {
                if (time() <= $user['reset_expires']) {
                    $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                    unset($user['reset_token']);
                    unset($user['reset_expires']);
                    saveUsers($users);
                    return ['success' => true, 'message' => 'Password updated successfully'];
                } else {
                    return ['success' => false, 'message' => 'Token expired'];
                }
            } else {
                return ['success' => false, 'message' => 'Invalid token'];
            }
        }
    }
    return ['success' => false, 'message' => 'User not found'];
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function logoutUser()
{
    session_destroy();
    header('Location: login.php');
    exit;
}
