<?php
require_once __DIR__ . '/../include/require-admin.php';

// Only accept logout from the signed-in user's dashboard form.
$token = $_POST['token'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !is_string($token)
    || !hash_equals($_SESSION['logout_token'], $token)) {
    http_response_code(403);
    exit('Open the dashboard to sign out.');
}

// End the server-side session and expire its browser cookie.
$_SESSION = [];
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => SAU_BASE . '/',
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_destroy();

header('Location: login.php', true, 303);
exit;
