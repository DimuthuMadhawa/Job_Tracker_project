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

// Check if user is admin (admins cannot apply)
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    exit;
}

require_once '../config/db.php';

// Get job ID
$job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

if (!$job_id) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

// Fetch job details
$stmt = $pdo->prepare('SELECT * FROM job_vacancies WHERE id = ? AND is_active = 1');
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

// Check if user has already applied
$stmt = $pdo->prepare('SELECT id FROM job_applications WHERE user_id = ? AND job_vacancy_id = ?');
$stmt->execute([$_SESSION['user_id'], $job_id]);
if ($stmt->fetch()) {
    $_SESSION['error'] = 'You have already applied for this job!';
    header('Location: ' . base_url('user/view_job.php?id=' . $job_id));
    exit;
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    
    if (empty($cover_letter)) {
        $error = 'Please provide a cover letter.';
    } elseif (strlen($cover_letter) < 50) {
        $error = 'Cover letter must be at least 50 characters long.';
    } else {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO job_applications (user_id, job_vacancy_id, cover_letter, status, applied_date)
                VALUES (?, ?, ?, "Pending", NOW())
            ');
            $stmt->execute([$_SESSION['user_id'], $job_id, $cover_letter]);
            
            $_SESSION['success'] = 'Your application has been submitted successfully!';
            header('Location: ' . base_url('user/user_dashboard.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to submit application. Please try again.';
        }
    }
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="view_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Job Details
                </a>
            </div>

            <!-- Job Summary Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Job Details</h5>
                </div>
                <div class="card-body">
                    <h4 class="fw-bold text-primary"><?= htmlspecialchars($job['job_title']) ?></h4>
                    <h6 class="text-muted mb-3"><?= htmlspecialchars($job['company_name']) ?></h6>
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted">Location:</small><br>
                            <strong><?= htmlspecialchars($job['location']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Type:</small><br>
                            <strong><?= htmlspecialchars($job['job_type']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Salary:</small><br>
                            <strong><?= htmlspecialchars($job['salary_range']) ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Submit Your Application</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>Applicant Name
                            </label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" disabled>
                        </div>

                        <div class="mb-4">
                            <label for="cover_letter" class="form-label fw-bold">
                                <i class="fas fa-file-alt me-1"></i>Cover Letter <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                id="cover_letter" 
                                name="cover_letter" 
                                class="form-control" 
                                rows="10" 
                                required
                                placeholder="Introduce yourself and explain why you're a great fit for this position...&#10;&#10;Include:&#10;- Your relevant experience and skills&#10;- Why you're interested in this role&#10;- What makes you a strong candidate&#10;&#10;Minimum 50 characters required."
                            ><?= htmlspecialchars($_POST['cover_letter'] ?? '') ?></textarea>
                            <small class="text-muted">Minimum 50 characters</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Your application will be reviewed by the employer. You'll receive updates on your dashboard.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Application
                            </button>
                            <a href="view_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
