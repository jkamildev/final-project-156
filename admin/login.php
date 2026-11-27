<?php
require_once __DIR__ . '/../include/admin-session.php';

if (($_SESSION['sau_admin'] ?? false) === true) {
    header('Location: dashboard.php', true, 303);
    exit;
}

// The token ensures a sign-in submission came from this session's form.
$_SESSION['login_token'] ??= bin2hex(random_bytes(32));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $token = $_POST['token'] ?? '';
    $account = require __DIR__ . '/../config/admin-account.php';

    if (is_string($token) && hash_equals($_SESSION['login_token'], $token)
        && $username === $account['username'] && is_string($password)
        && password_verify($password, $account['password_hash'])) {
        // Give the authenticated user a fresh session ID.
        session_regenerate_id(true);
        unset($_SESSION['login_token']);
        $_SESSION['sau_admin'] = true;
        $_SESSION['logout_token'] = bin2hex(random_bytes(32));
        header('Location: dashboard.php', true, 303);
        exit;
    }

    $error = 'Sign-in failed. Check your username and password and try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SAU CSE</title>
    <link rel="stylesheet" href="assets/dashboard.css">
</head>
<body>
    <main class="container" style="max-width: 520px;">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <h1>Admin Login</h1>
        <p class="intro">Sign in to manage the CSE website.</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form class="editor" method="post" action="login.php">
            <input type="hidden" name="token" value="<?php echo $_SESSION['login_token']; ?>">

            <label for="username">Username</label>
            <input id="username" name="username" type="text" autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <div class="actions">
                <button type="submit">Sign in</button>
                <a href="../index.php">Back to website</a>
            </div>
        </form>
    </main>
</body>
</html>
