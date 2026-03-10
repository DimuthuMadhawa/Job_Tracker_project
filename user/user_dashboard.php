<?php
// User Dashboard
session_start();
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('public/login.php'));
    exit;
}

// Check if user is admin (redirect to admin dashboard)
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    exit;
}

require_once '../config/db.php';

// Get user's applications count
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM job_applications WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$applications_count = $stmt->fetch()['total'];

// Get user's pending applications
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM job_applications WHERE user_id = ? AND status = "Pending"');
$stmt->execute([$_SESSION['user_id']]);
$pending_count = $stmt->fetch()['total'];

// Get user's accepted applications
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM job_applications WHERE user_id = ? AND status = "Accepted"');
$stmt->execute([$_SESSION['user_id']]);
$accepted_count = $stmt->fetch()['total'];

// Get user's rejected applications
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM job_applications WHERE user_id = ? AND status = "Rejected"');
$stmt->execute([$_SESSION['user_id']]);
$rejected_count = $stmt->fetch()['total'];

// Get recent applications (last 5)
$stmt = $pdo->prepare('
    SELECT ja.*, jv.job_title, jv.company_name 
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    WHERE ja.user_id = ?
    ORDER BY ja.applied_date DESC
    LIMIT 5
');
$stmt->execute([$_SESSION['user_id']]);
$recent_applications = $stmt->fetchAll();

// Get all available jobs
$stmt = $pdo->query('SELECT * FROM job_vacancies WHERE is_active = 1 ORDER BY posted_date DESC');
$all_jobs = $stmt->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 bg-light sidebar py-4">
            <div class="text-center mb-4">
                <i class="fas fa-user-circle fa-4x text-primary"></i>
                <h5 class="mt-2"><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
                <p class="text-muted small"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="user_dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#availableJobs">
                        <i class="fas fa-briefcase me-2"></i>Available Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#myApplications">
                        <i class="fas fa-file-alt me-2"></i>My Applications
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
                <i class="fas fa-tachometer-alt me-2"></i>User Dashboard
            </h2>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-paper-plane me-2"></i>Total Applications
                            </h5>
                            <h2 class="mb-0"><?= $applications_count ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-clock me-2"></i>Pending
                            </h5>
                            <h2 class="mb-0"><?= $pending_count ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-check-circle me-2"></i>Accepted
                            </h5>
                            <h2 class="mb-0"><?= $accepted_count ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-times-circle me-2"></i>Rejected
                            </h5>
                            <h2 class="mb-0"><?= $rejected_count ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card mb-4" id="myApplications">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>My Recent Applications
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($recent_applications) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                        <th>Interview Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_applications as $app): ?>
                                        <tr>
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
                                                <?php if ($app['interview_date']): ?>
                                                    <?= date('M d, Y', strtotime($app['interview_date'])) ?>
                                                    <?= $app['interview_time'] ? date('h:i A', strtotime($app['interview_time'])) : '' ?>
                                                <?php else: ?>
                                                    Not scheduled
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="view_application.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-info">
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
                            You haven't applied for any jobs yet. Browse available jobs below!
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Available Jobs -->
            <div class="card" id="availableJobs">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-briefcase me-2"></i>Available Job Vacancies
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($all_jobs) > 0): ?>
                        <div class="row">
                            <?php foreach ($all_jobs as $job): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= htmlspecialchars($job['job_title']) ?></h5>
                                            <h6 class="card-subtitle mb-2 text-muted">
                                                <i class="fas fa-building me-1"></i>
                                                <?= htmlspecialchars($job['company_name']) ?>
                                            </h6>
                                            <p class="card-text">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                <?= htmlspecialchars($job['location']) ?>
                                            </p>
                                            <p class="card-text">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    Posted: <?= date('M d, Y', strtotime($job['posted_date'])) ?>
                                                </small>
                                            </p>
                                            
                                            <?php
                                            // Check if user already applied
                                            $check = $pdo->prepare('SELECT id FROM job_applications WHERE user_id = ? AND job_vacancy_id = ?');
                                            $check->execute([$_SESSION['user_id'], $job['id']]);
                                            $already_applied = $check->fetch();
                                            ?>
                                            
                                            <?php if ($already_applied): ?>
                                                <button class="btn btn-secondary btn-sm" disabled>
                                                    <i class="fas fa-check me-1"></i>Already Applied
                                                </button>
                                            <?php else: ?>
                                                <a href="apply_job.php?job_id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-paper-plane me-1"></i>Apply Now
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="view_job.php?id=<?= $job['id'] ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No job vacancies available at the moment. Please check back later!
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
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

.sidebar .nav-link {
    color: #333;
    padding: 10px 15px;
    margin-bottom: 5px;
    border-radius: 5px;
    transition: all 0.3s;
}

.sidebar .nav-link:hover {
    background-color: #e9ecef;
}

.sidebar .nav-link.active {
    background-color: #0d6efd;
    color: white;
}

.card {
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>

<?php require_once '../includes/footer.php'; ?>
