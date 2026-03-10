<?php
// Old export_pdf.php - Redirecting to new system
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Export functionality will be added later
header('Location: user_dashboard.php');
exit;
