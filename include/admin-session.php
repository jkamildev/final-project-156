<?php
// Match the project's URL folder in XAMPP.
const SAU_BASE = '/SAU_Project';

// Use a dedicated session cookie for this project's admin login.
session_name('SAUAdminSession');
session_start([
    'use_strict_mode' => 1,
    'cookie_path' => SAU_BASE . '/',
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Strict',
]);

// Ask the browser not to cache admin pages, especially after logout.
header('Cache-Control: no-store');
