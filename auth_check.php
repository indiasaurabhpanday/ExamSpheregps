<?php
require_once '../config.php'; // Adjust path based on location

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? '';

// Role-specific checks can be added here
?>

