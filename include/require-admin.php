<?php
require_once __DIR__ . '/admin-session.php';

// Stop direct access before the page displays content or changes the database.
if (($_SESSION['sau_admin'] ?? false) !== true) {
    header('Location: ' . SAU_BASE . '/admin/login.php', true, 303);
    exit;
}
