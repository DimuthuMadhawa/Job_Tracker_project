<?php
// Enable error reporting
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ' . base_url('public/login.php'));
    exit;
}

require_once '../config/db.php';

// Get filter
$status_filter = $_GET['status'] ?? 'all';

// Build query
$sql = '
    SELECT ja.*, jv.job_title, jv.company_name, u.name as applicant_name, u.email as applicant_email
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    JOIN users u ON ja.user_id = u.id
    WHERE jv.admin_id = ?
';

if ($status_filter !== 'all') {
    $sql .= ' AND ja.status = ?';
}

$sql .= ' ORDER BY ja.applied_date DESC';

$stmt = $pdo->prepare($sql);
if ($status_filter !== 'all') {
    $stmt->execute([$_SESSION['user_id'], $status_filter]);
} else {
    $stmt->execute([$_SESSION['user_id']]);
}
$applications = $stmt->fetchAll();

// Get statistics
$stats = $pdo->prepare('
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN ja.status = "Pending" THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN ja.status = "Accepted" THEN 1 ELSE 0 END) as accepted,
        SUM(CASE WHEN ja.status = "Rejected" THEN 1 ELSE 0 END) as rejected,
        SUM(CASE WHEN ja.status = "Interview Scheduled" THEN 1 ELSE 0 END) as interview
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    WHERE jv.admin_id = ?
');
$stats->execute([$_SESSION['user_id']]);
$stats = $stats->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.css" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-4" href="admin_dashboard.php">
            <i class="fas fa-briefcase me-2"></i>Job Tracker - Admin
        </a>
        <div class="ms-auto">
            <a href="admin_dashboard.php" class="btn btn-light">
                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid py-4">
    <h2 class="mb-4"><i class="fas fa-file-alt me-2"></i>Manage Applications</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3><?= $stats['total'] ?></h3>
                    <small>Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3><?= $stats['pending'] ?></h3>
                    <small>Pending</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?= $stats['accepted'] ?></h3>
                    <small>Accepted</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3><?= $stats['rejected'] ?></h3>
                    <small>Rejected</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3><?= $stats['interview'] ?></h3>
                    <small>Interview</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $status_filter === 'all' ? 'active' : '' ?>" href="?status=all">
                All Applications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $status_filter === 'Pending' ? 'active' : '' ?>" href="?status=Pending">
                Pending
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $status_filter === 'Accepted' ? 'active' : '' ?>" href="?status=Accepted">
                Accepted
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $status_filter === 'Rejected' ? 'active' : '' ?>" href="?status=Rejected">
                Rejected
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $status_filter === 'Interview Scheduled' ? 'active' : '' ?>" href="?status=Interview Scheduled">
                Interview Scheduled
            </a>
        </li>
    </ul>

    <!-- Applications Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($applications)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No applications found</h4>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Applicant</th>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($app['applicant_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($app['applicant_email']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($app['job_title']) ?></td>
                                    <td><?= htmlspecialchars($app['company_name']) ?></td>
                                    <td><?= date('M d, Y', strtotime($app['applied_date'])) ?></td>
                                    <td>
                                        <?php
                                        $badge_class = match($app['status']) {
                                            'Pending' => 'bg-warning',
                                            'Accepted' => 'bg-success',
                                            'Rejected' => 'bg-danger',
                                            'Interview Scheduled' => 'bg-info',
                                            default => 'bg-secondary'
                                        };
                                        ?>
                                        <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($app['status']) ?></span>
                                    </td>
                                    <td>
                                        <a href="admin_view_application.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i>View & Respond
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
