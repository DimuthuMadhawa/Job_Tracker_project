<?php
// Enable error reporting
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once '../config/db.php';

// Get job ID from URL
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$job_id) {
    header('Location: ' . base_url('public/home.php'));
    exit;
}

// Fetch job details
$stmt = $pdo->prepare('
    SELECT jv.*, u.name as admin_name, u.email as admin_email
    FROM job_vacancies jv
    LEFT JOIN users u ON jv.admin_id = u.id
    WHERE jv.id = ?
');
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    header('Location: ' . base_url('public/home.php'));
    exit;
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

// Check if user has already applied (if logged in)
$hasApplied = false;
if ($isLoggedIn && !$isAdmin) {
    $stmt = $pdo->prepare('SELECT id FROM job_applications WHERE user_id = ? AND job_vacancy_id = ?');
    $stmt->execute([$_SESSION['user_id'], $job_id]);
    $hasApplied = $stmt->fetch() !== false;
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="container my-5">
    <!-- Back Button -->
    <div class="mb-3">
        <a href="<?= $isLoggedIn ? ($isAdmin ? 'admin_dashboard.php' : 'user_dashboard.php') : 'home.php' ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Job Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 fw-bold text-primary mb-2">
                                <?= htmlspecialchars($job['job_title']) ?>
                            </h1>
                            <h5 class="text-muted">
                                <i class="fas fa-building me-2"></i><?= htmlspecialchars($job['company_name']) ?>
                            </h5>
                        </div>
                        <span class="badge bg-info fs-6"><?= htmlspecialchars($job['job_type']) ?></span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Location</small>
                                    <strong><?= htmlspecialchars($job['location']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-dollar-sign text-success me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Salary Range</small>
                                    <strong><?= htmlspecialchars($job['salary_range']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Posted</small>
                                    <strong><?= date('M d, Y', strtotime($job['posted_date'])) ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($job['deadline_date']): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-hourglass-end me-2"></i>
                            <strong>Application Deadline:</strong> <?= date('M d, Y', strtotime($job['deadline_date'])) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Job Description -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Job Description</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($job['job_description']) ?></p>
                </div>
            </div>

            <!-- Requirements -->
            <?php if ($job['requirements']): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Requirements</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($job['requirements']) ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Apply Card -->
            <div class="card shadow-sm mb-4 border-primary">
                <div class="card-body text-center">
                    <i class="fas fa-paper-plane fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold mb-3">Interested in this position?</h5>
                    
                    <?php if (!$isLoggedIn): ?>
                        <p class="text-muted mb-3">Please sign in or register to apply</p>
                        <div class="d-grid gap-2">
                            <a href="../public/login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-1"></i>Sign In to Apply
                            </a>
                            <a href="../public/register.php" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus me-1"></i>Register Now
                            </a>
                        </div>
                    <?php elseif ($isAdmin): ?>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            You are logged in as an admin.
                        </div>
                    <?php elseif ($hasApplied): ?>
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>You have already applied!</strong>
                            <br><small>Check your dashboard for application status</small>
                        </div>
                        <a href="user_dashboard.php" class="btn btn-outline-primary mt-3">
                            <i class="fas fa-tachometer-alt me-1"></i>Go to Dashboard
                        </a>
                    <?php else: ?>
                        <a href="apply_job.php?job_id=<?= $job['id'] ?>" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Job Info -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">Job Information</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-briefcase text-primary me-2"></i>
                            <strong>Type:</strong> <?= htmlspecialchars($job['job_type']) ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <strong>Location:</strong> <?= htmlspecialchars($job['location']) ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-dollar-sign text-success me-2"></i>
                            <strong>Salary:</strong> <?= htmlspecialchars($job['salary_range']) ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-calendar text-info me-2"></i>
                            <strong>Posted:</strong> <?= date('M d, Y', strtotime($job['posted_date'])) ?>
                        </li>
                        <?php if ($job['deadline_date']): ?>
                            <li class="mb-0">
                                <i class="fas fa-hourglass-end text-warning me-2"></i>
                                <strong>Deadline:</strong> <?= date('M d, Y', strtotime($job['deadline_date'])) ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
