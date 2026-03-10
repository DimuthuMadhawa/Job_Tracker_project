<?php
// Old add.php - Redirecting to new system
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect based on user role
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    // Admin should add jobs, not applications
    header('Location: admin_add_job.php');
} else {
    // Users should browse and apply for jobs
    header('Location: user_dashboard.php#availableJobs');
}
exit;
