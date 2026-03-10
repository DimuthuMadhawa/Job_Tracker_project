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

// Get all jobs posted by this admin
$stmt = $pdo->prepare('
    SELECT jv.*, 
           COUNT(DISTINCT ja.id) as application_count,
           COUNT(DISTINCT CASE WHEN ja.status = "Pending" THEN ja.id END) as pending_count
    FROM job_vacancies jv
    LEFT JOIN job_applications ja ON jv.id = ja.job_vacancy_id
    WHERE jv.admin_id = ?
    GROUP BY jv.id
    ORDER BY jv.posted_date DESC
');
$stmt->execute([$_SESSION['user_id']]);
$jobs = $stmt->fetchAll();

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $job_id = (int)$_GET['delete'];
    
    // Verify ownership
    $stmt = $pdo->prepare('SELECT id FROM job_vacancies WHERE id = ? AND admin_id = ?');
    $stmt->execute([$job_id, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        // Delete related applications first
        $stmt = $pdo->prepare('DELETE FROM job_applications WHERE job_vacancy_id = ?');
        $stmt->execute([$job_id]);
        
        // Delete the job
        $stmt = $pdo->prepare('DELETE FROM job_vacancies WHERE id = ?');
        $stmt->execute([$job_id]);
        
        $_SESSION['success'] = 'Job vacancy deleted successfully!';
    } else {
        $_SESSION['error'] = 'You do not have permission to delete this job.';
    }
    
    header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
    exit;
}

// Handle toggle active status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $job_id = (int)$_GET['toggle'];
    
    $stmt = $pdo->prepare('SELECT is_active FROM job_vacancies WHERE id = ? AND admin_id = ?');
    $stmt->execute([$job_id, $_SESSION['user_id']]);
    $job = $stmt->fetch();
    
    if ($job) {
        $new_status = $job['is_active'] ? 0 : 1;
        $stmt = $pdo->prepare('UPDATE job_vacancies SET is_active = ? WHERE id = ?');
        $stmt->execute([$new_status, $job_id]);
        
        $_SESSION['success'] = $new_status ? 'Job activated successfully!' : 'Job deactivated successfully!';
    }
    
    header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Admin</title>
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
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-briefcase me-2"></i>Manage Job Vacancies</h2>
                <a href="admin_add_job.php" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i>Add New Job
                </a>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if (empty($jobs)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No job vacancies posted yet</h4>
                            <p class="text-muted">Click the button above to add your first job vacancy</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Posted</th>
                                        <th>Applications</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jobs as $job): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($job['job_title']) ?></strong>
                                            </td>
                                            <td><?= htmlspecialchars($job['company_name']) ?></td>
                                            <td>
                                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                <?= htmlspecialchars($job['location']) ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= htmlspecialchars($job['job_type']) ?></span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($job['posted_date'])) ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?= $job['application_count'] ?> total</span>
                                                <?php if ($job['pending_count'] > 0): ?>
                                                    <span class="badge bg-warning"><?= $job['pending_count'] ?> pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($job['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="../user/view_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="admin_edit_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?toggle=<?= $job['id'] ?>" class="btn btn-outline-info" title="Toggle Active Status" 
                                                       onclick="return confirm('Toggle job status?');">
                                                        <i class="fas fa-toggle-<?= $job['is_active'] ? 'on' : 'off' ?>"></i>
                                                    </a>
                                                    <a href="?delete=<?= $job['id'] ?>" class="btn btn-outline-danger" title="Delete" 
                                                       onclick="return confirm('Are you sure? This will also delete all related applications!');">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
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
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
