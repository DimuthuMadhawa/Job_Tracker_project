<?php
// Admin Dashboard
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('public/login.php'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

require_once '../config/db.php';

// Get statistics
$total_jobs = $pdo->query('SELECT COUNT(*) as total FROM job_vacancies')->fetch()['total'];
$total_applications = $pdo->query('SELECT COUNT(*) as total FROM job_applications')->fetch()['total'];
$pending_applications = $pdo->query('SELECT COUNT(*) as total FROM job_applications WHERE status = "Pending"')->fetch()['total'];
$total_users = $pdo->query('SELECT COUNT(*) as total FROM users WHERE is_admin = 0')->fetch()['total'];

// Get recent applications
$recent_apps = $pdo->query('
    SELECT ja.*, jv.job_title, jv.company_name, u.name as applicant_name, u.email as applicant_email
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    JOIN users u ON ja.user_id = u.id
    ORDER BY ja.applied_date DESC
    LIMIT 10
')->fetchAll();

// Get all jobs posted by this admin
$admin_jobs = $pdo->prepare('SELECT * FROM job_vacancies WHERE admin_id = ? ORDER BY posted_date DESC');
$admin_jobs->execute([$_SESSION['user_id']]);
$jobs = $admin_jobs->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 bg-dark text-white sidebar py-4">
            <div class="text-center mb-4">
                <i class="fas fa-user-shield fa-4x text-warning"></i>
                <h5 class="mt-2"><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
                <p class="text-muted small">Administrator</p>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active text-white" href="admin_dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_manage_jobs.php">
                        <i class="fas fa-briefcase me-2"></i>Manage Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_manage_applications.php">
                        <i class="fas fa-file-alt me-2"></i>Manage Applications
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_users.php">
                        <i class="fas fa-users me-2"></i>Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_analytics.php">
                        <i class="fas fa-chart-bar me-2"></i>Analytics
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="../public/logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 px-4 py-4">
            <h2 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
            </h2>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-briefcase me-2"></i>Total Jobs
                            </h5>
                            <h2 class="mb-0"><?= $total_jobs ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-paper-plane me-2"></i>Applications
                            </h5>
                            <h2 class="mb-0"><?= $total_applications ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-clock me-2"></i>Pending
                            </h5>
                            <h2 class="mb-0"><?= $pending_applications ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-users me-2"></i>Total Users
                            </h5>
                            <h2 class="mb-0"><?= $total_users ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <a href="admin_add_job.php" class="btn btn-success me-2 mb-2">
                        <i class="fas fa-plus me-1"></i>Add New Job
                    </a>
                    <a href="admin_manage_applications.php" class="btn btn-warning me-2 mb-2">
                        <i class="fas fa-tasks me-1"></i>Review Applications
                    </a>
                    <a href="admin_analytics.php" class="btn btn-info me-2 mb-2">
                        <i class="fas fa-chart-line me-1"></i>View Analytics
                    </a>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Recent Applications
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($recent_apps) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_apps as $app): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($app['applicant_name']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($app['applicant_email']) ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($app['job_title']) ?></td>
                                            <td><?= htmlspecialchars($app['company_name']) ?></td>
                                            <td><?= date('M d, Y', strtotime($app['applied_date'])) ?></td>
                                            <td>
                                                <?php if ($app['status'] === 'Pending'): ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php elseif ($app['status'] === 'Accepted'): ?>
                                                    <span class="badge bg-success">Accepted</span>
                                                <?php elseif ($app['status'] === 'Interview Scheduled'): ?>
                                                    <span class="badge bg-info">Interview Scheduled</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="admin_view_application.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No applications received yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Posted Jobs -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-briefcase me-2"></i>Your Posted Jobs
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($jobs) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Location</th>
                                        <th>Posted On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jobs as $job): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($job['job_title']) ?></td>
                                            <td><?= htmlspecialchars($job['company_name']) ?></td>
                                            <td><?= htmlspecialchars($job['location']) ?></td>
                                            <td><?= date('M d, Y', strtotime($job['posted_date'])) ?></td>
                                            <td>
                                                <a href="admin_edit_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="admin_delete_job.php?id=<?= $job['id'] ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this job?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            You haven't posted any jobs yet. 
                            <a href="admin_add_job.php" class="alert-link">Click here to add your first job!</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.sidebar {
    min-height: 100vh;
    box-shadow: 2px 0 5px rgba(0,0,0,0.3);
}

.sidebar .nav-link {
    padding: 10px 15px;
    margin-bottom: 5px;
    border-radius: 5px;
    transition: all 0.3s;
}

.sidebar .nav-link:hover {
    background-color: rgba(255,255,255,0.1);
}

.sidebar .nav-link.active {
    background-color: #0d6efd;
}

.card {
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>

<?php require_once '../includes/footer.php'; ?>
