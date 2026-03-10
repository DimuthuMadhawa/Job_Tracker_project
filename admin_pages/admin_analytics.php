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

// Get analytics data
$total_jobs = $pdo->query('SELECT COUNT(*) as total FROM job_vacancies')->fetch()['total'];
$active_jobs = $pdo->query('SELECT COUNT(*) as total FROM job_vacancies WHERE is_active = 1')->fetch()['total'];
$total_apps = $pdo->query('SELECT COUNT(*) as total FROM job_applications')->fetch()['total'];
$total_users = $pdo->query('SELECT COUNT(*) as total FROM users WHERE is_admin = 0')->fetch()['total'];

// Applications by status
$stmt = $pdo->query('
    SELECT status, COUNT(*) as count 
    FROM job_applications 
    GROUP BY status
');
$status_data = [];
while ($row = $stmt->fetch()) {
    $status_data[$row['status']] = $row['count'];
}

// Applications per job
$stmt = $pdo->query('
    SELECT jv.job_title, jv.company_name, COUNT(ja.id) as app_count
    FROM job_vacancies jv
    LEFT JOIN job_applications ja ON jv.id = ja.job_vacancy_id
    GROUP BY jv.id
    ORDER BY app_count DESC
    LIMIT 10
');
$top_jobs = $stmt->fetchAll();

// Recent registrations
$stmt = $pdo->query('
    SELECT name, email, created_at
    FROM users
    WHERE is_admin = 0
    ORDER BY created_at DESC
    LIMIT 5
');
$recent_users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin</title>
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
    <h2 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Analytics Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h1><?= $total_jobs ?></h1>
                    <p class="mb-0"><i class="fas fa-briefcase me-1"></i>Total Jobs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h1><?= $active_jobs ?></h1>
                    <p class="mb-0"><i class="fas fa-check-circle me-1"></i>Active Jobs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h1><?= $total_apps ?></h1>
                    <p class="mb-0"><i class="fas fa-paper-plane me-1"></i>Applications</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h1><?= $total_users ?></h1>
                    <p class="mb-0"><i class="fas fa-users me-1"></i>Users</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Applications by Status -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Applications by Status</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td class="text-end"><strong><?= $status_data['Pending'] ?? 0 ?></strong></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-success">Accepted</span></td>
                                <td class="text-end"><strong><?= $status_data['Accepted'] ?? 0 ?></strong></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">Rejected</span></td>
                                <td class="text-end"><strong><?= $status_data['Rejected'] ?? 0 ?></strong></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-info">Interview Scheduled</span></td>
                                <td class="text-end"><strong><?= $status_data['Interview Scheduled'] ?? 0 ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Registrations</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_users)): ?>
                        <p class="text-muted text-center">No users yet</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($recent_users as $user): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($user['name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                                    </div>
                                    <small><?= date('M d', strtotime($user['created_at'])) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Jobs by Applications -->
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Top Jobs by Application Count</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Applications</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; foreach ($top_jobs as $job): ?>
                            <tr>
                                <td><strong><?= $rank++ ?></strong></td>
                                <td><?= htmlspecialchars($job['job_title']) ?></td>
                                <td><?= htmlspecialchars($job['company_name']) ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= $job['app_count'] ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
