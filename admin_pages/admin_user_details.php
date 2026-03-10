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

// Get user ID
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    header('Location: ' . base_url('admin_pages/admin_users.php'));
    exit;
}

// Fetch user details
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? AND is_admin = 0');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    header('Location: ' . base_url('admin_pages/admin_users.php'));
    exit;
}

// Get user's applications
$stmt = $pdo->prepare('
    SELECT ja.*, jv.job_title, jv.company_name
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    WHERE ja.user_id = ?
    ORDER BY ja.applied_date DESC
');
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();

// Get statistics
$total_apps = count($applications);
$pending_apps = count(array_filter($applications, fn($app) => $app['status'] === 'Pending'));
$accepted_apps = count(array_filter($applications, fn($app) => $app['status'] === 'Accepted'));
$rejected_apps = count(array_filter($applications, fn($app) => $app['status'] === 'Rejected'));
$interview_apps = count(array_filter($applications, fn($app) => $app['status'] === 'Interview Scheduled'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - <?= htmlspecialchars($user['name']) ?></title>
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

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="admin_users.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Users
                </a>
            </div>

            <!-- User Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i>User Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">USER ID</label>
                                <h5><?= $user['id'] ?></h5>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">FULL NAME</label>
                                <h5><?= htmlspecialchars($user['name']) ?></h5>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">EMAIL ADDRESS</label>
                                <h5><?= htmlspecialchars($user['email']) ?></h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">REGISTRATION DATE</label>
                                <h5><?= date('l, F d, Y', strtotime($user['created_at'])) ?></h5>
                                <small class="text-muted"><?= date('h:i A', strtotime($user['created_at'])) ?></small>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">ACCOUNT TYPE</label>
                                <h5>
                                    <span class="badge bg-info">Regular User</span>
                                </h5>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">MEMBER SINCE</label>
                                <h5>
                                    <?php
                                    $created = new DateTime($user['created_at']);
                                    $now = new DateTime();
                                    $diff = $created->diff($now);
                                    
                                    if ($diff->y > 0) {
                                        echo $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
                                    } elseif ($diff->m > 0) {
                                        echo $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
                                    } elseif ($diff->d > 0) {
                                        echo $diff->d . ' day' . ($diff->d > 1 ? 's' : '');
                                    } else {
                                        echo 'Today';
                                    }
                                    ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Statistics -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Application Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-2">
                            <div class="p-3">
                                <h2 class="text-primary"><?= $total_apps ?></h2>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="p-3">
                                <h2 class="text-warning"><?= $pending_apps ?></h2>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <h2 class="text-success"><?= $accepted_apps ?></h2>
                                <small class="text-muted">Accepted</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="p-3">
                                <h2 class="text-danger"><?= $rejected_apps ?></h2>
                                <small class="text-muted">Rejected</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <h2 class="text-info"><?= $interview_apps ?></h2>
                                <small class="text-muted">Interviews</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User's Applications -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Application History (<?= $total_apps ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($applications)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No Applications Yet</h4>
                            <p class="text-muted">This user hasn't applied for any jobs.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Interview</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($applications as $app): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($app['job_title']) ?></strong>
                                            </td>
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
                                                <?php if ($app['interview_date']): ?>
                                                    <small>
                                                        <?= date('M d, Y', strtotime($app['interview_date'])) ?>
                                                        <?php if ($app['interview_time']): ?>
                                                            <br><?= date('h:i A', strtotime($app['interview_time'])) ?>
                                                        <?php endif; ?>
                                                    </small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="admin_view_application.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye me-1"></i>View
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

            <div class="text-center mt-4">
                <a href="admin_users.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to All Users
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="fas fa-briefcase me-2"></i>Job Tracker</h5>
                <p class="text-muted">Admin Panel</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0">&copy; 2026 Job Tracker. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
