<?php
// Enable error reporting
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('public/login.php'));
    exit;
}

// Redirect admins to their dashboard
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    exit;
}

require_once '../config/db.php';

// Get application ID
$app_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$app_id) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

// Fetch application details (verify it belongs to this user)
$stmt = $pdo->prepare('
    SELECT ja.*, jv.job_title, jv.company_name, jv.location, jv.job_type, jv.salary_range
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    WHERE ja.id = ? AND ja.user_id = ?
');
$stmt->execute([$app_id, $_SESSION['user_id']]);
$application = $stmt->fetch();

if (!$application) {
    $_SESSION['error'] = 'Application not found or you do not have permission to view it.';
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="user_dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <!-- Application Status Alert -->
            <div class="alert alert-<?php
                echo match($application['status']) {
                    'Pending' => 'warning',
                    'Accepted' => 'success',
                    'Rejected' => 'danger',
                    'Interview Scheduled' => 'info',
                    default => 'secondary'
                };
            ?> shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-<?php
                                echo match($application['status']) {
                                    'Pending' => 'clock',
                                    'Accepted' => 'check-circle',
                                    'Rejected' => 'times-circle',
                                    'Interview Scheduled' => 'calendar-check',
                                    default => 'info-circle'
                                };
                            ?> me-2"></i>
                            Application Status: <strong><?= htmlspecialchars($application['status']) ?></strong>
                        </h5>
                    </div>
                    <div>
                        <small>Applied: <?= date('M d, Y', strtotime($application['applied_date'])) ?></small>
                    </div>
                </div>
            </div>

            <!-- Job Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Job Information</h5>
                </div>
                <div class="card-body">
                    <h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($application['job_title']) ?></h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-2">
                                <i class="fas fa-building text-primary me-2"></i>
                                <strong>Company:</strong> <?= htmlspecialchars($application['company_name']) ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <strong>Location:</strong> <?= htmlspecialchars($application['location']) ?>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-2">
                                <i class="fas fa-briefcase text-info me-2"></i>
                                <strong>Job Type:</strong> <?= htmlspecialchars($application['job_type']) ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-dollar-sign text-success me-2"></i>
                                <strong>Salary Range:</strong> <?= htmlspecialchars($application['salary_range']) ?>
                            </p>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="view_job.php?id=<?= $application['job_vacancy_id'] ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>View Full Job Details
                        </a>
                    </div>
                </div>
            </div>

            <!-- Your Cover Letter -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Your Cover Letter</h5>
                </div>
                <div class="card-body">
                    <p style="white-space: pre-line;"><?= htmlspecialchars($application['cover_letter']) ?></p>
                </div>
            </div>

            <!-- Interview Details (if scheduled) -->
            <?php if ($application['status'] === 'Interview Scheduled' && $application['interview_date']): ?>
                <div class="card shadow-sm mb-4 border-info">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Interview Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-calendar text-info me-2"></i>
                                    <strong>Date:</strong> <?= date('l, F d, Y', strtotime($application['interview_date'])) ?>
                                </p>
                            </div>
                            <?php if ($application['interview_time']): ?>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <i class="fas fa-clock text-info me-2"></i>
                                        <strong>Time:</strong> <?= date('h:i A', strtotime($application['interview_time'])) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Tip:</strong> Make sure to prepare well and arrive on time. Good luck!
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Admin Response/Feedback -->
            <?php if (!empty($application['admin_response'])): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-<?php
                        echo match($application['status']) {
                            'Accepted' => 'success',
                            'Rejected' => 'danger',
                            'Interview Scheduled' => 'info',
                            default => 'secondary'
                        };
                    ?> text-white">
                        <h5 class="mb-0"><i class="fas fa-comment-dots me-2"></i>Employer's Response</h5>
                    </div>
                    <div class="card-body">
                        <p style="white-space: pre-line;" class="mb-0"><?= htmlspecialchars($application['admin_response']) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Status-specific messages -->
            <?php if ($application['status'] === 'Pending'): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-hourglass-half me-2"></i>
                    <strong>Your application is under review.</strong> The employer will get back to you soon. You can check the status anytime from your dashboard.
                </div>
            <?php elseif ($application['status'] === 'Accepted'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Congratulations!</strong> Your application has been accepted. The employer will contact you with next steps.
                </div>
            <?php elseif ($application['status'] === 'Rejected'): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle me-2"></i>
                    Unfortunately, your application was not selected for this position. Don't give up - keep applying to other opportunities!
                </div>
            <?php endif; ?>

            <div class="text-center">
                <a href="user_dashboard.php" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
