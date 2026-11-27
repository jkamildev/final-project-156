<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../include/require-admin.php';
// Go up once from include to SAU_Project, then open config.
require_once __DIR__ . "/../config/dbconnection.php";

// Use your dashboard's admin login check here if your project has one.

// Read the table name and ID sent by the Delete link.
$table = $_GET['table'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Each allowed table has its own return page.
// Paths here start from the folder containing delete.php.
$returnPages = [
    'faculty_members' => '../admin/resources/faculty-information.php'
];

if (!is_string($table) || !isset($returnPages[$table]) || !$id || $id < 1) {
    http_response_code(400);
    exit("Invalid table or ID.");
}

// The table comes from the allowed list, and the ID is an integer.
$sql = mysqli_query($conn, "DELETE FROM `$table` WHERE id = $id");

if ($sql) {
    header("Location: " . $returnPages[$table]);
    exit();
}

http_response_code(500);
exit("The record could not be deleted.");