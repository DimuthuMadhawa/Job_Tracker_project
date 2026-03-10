<?php
// This file has been replaced by admin_analytics.php
// Redirect to the new analytics page

session_start();
require_once '../config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header('Location: ../public/login.php');
    exit;
}

if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    // Admin - redirect to admin analytics
    header('Location: admin_analytics.php');
} else {
    // Regular user - redirect to user dashboard
    header('Location: user_dashboard.php');
}
exit;
