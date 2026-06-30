<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;

// Already logged in? Go to the dashboard.
if (Auth::check()) {
    redirect('/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = post('username');
    $password = post('password');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } elseif (Auth::attempt($username, $password)) {
        set_flash('Welcome back, ' . (Auth::user()['full_name'] ?? '') . '!');
        redirect('/index.php');
    } else {
        $error = 'Invalid username or password.';
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <h1><?= e(APP_NAME) ?></h1>
        <p class="muted">Sign in to continue</p>

        <?php if ($error !== ''): ?>
            <div class="flash flash-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/login.php">
            <label>Username
                <input type="text" name="username" value="<?= e(post('username')) ?>" autofocus required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <p class="muted small">Default account &mdash; <strong>admin</strong> / <strong>admin123</strong></p>
    </div>
</body>
</html>
