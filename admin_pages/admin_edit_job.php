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

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$job_id) {
    header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
    exit;
}

// Fetch job details and verify ownership
$stmt = $pdo->prepare('SELECT * FROM job_vacancies WHERE id = ? AND admin_id = ?');
$stmt->execute([$job_id, $_SESSION['user_id']]);
$job = $stmt->fetch();

if (!$job) {
    $_SESSION['error'] = 'Job not found or you do not have permission to edit it.';
    header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
    exit;
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $job_description = trim($_POST['job_description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $salary_range = trim($_POST['salary_range'] ?? '');
    $job_type = $_POST['job_type'] ?? '';
    $requirements = trim($_POST['requirements'] ?? '');
    $deadline_date = $_POST['deadline_date'] ?? '';
    
    if (empty($company_name) || empty($job_title) || empty($job_description) || empty($location) || empty($job_type)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare('
                UPDATE job_vacancies 
                SET company_name = ?, job_title = ?, job_description = ?, location = ?, 
                    salary_range = ?, job_type = ?, requirements = ?, deadline_date = ?
                WHERE id = ?
            ');
            
            $stmt->execute([
                $company_name,
                $job_title,
                $job_description,
                $location,
                $salary_range,
                $job_type,
                $requirements,
                $deadline_date ?: null,
                $job_id
            ]);
            
            $_SESSION['success'] = 'Job updated successfully!';
            header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to update job: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job - Admin</title>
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
                <a href="admin_manage_jobs.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Manage Jobs
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Job Vacancy</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label fw-bold">
                                    <i class="fas fa-building me-1"></i>Company Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="company_name" name="company_name" class="form-control" 
                                       value="<?= htmlspecialchars($job['company_name']) ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="job_title" class="form-label fw-bold">
                                    <i class="fas fa-briefcase me-1"></i>Job Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="job_title" name="job_title" class="form-control" 
                                       value="<?= htmlspecialchars($job['job_title']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="job_description" class="form-label fw-bold">
                                <i class="fas fa-file-alt me-1"></i>Job Description <span class="text-danger">*</span>
                            </label>
                            <textarea id="job_description" name="job_description" class="form-control" rows="6" required><?= htmlspecialchars($job['job_description']) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="location" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt me-1"></i>Location <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="location" name="location" class="form-control" 
                                       value="<?= htmlspecialchars($job['location']) ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="salary_range" class="form-label fw-bold">
                                    <i class="fas fa-dollar-sign me-1"></i>Salary Range
                                </label>
                                <input type="text" id="salary_range" name="salary_range" class="form-control" 
                                       value="<?= htmlspecialchars($job['salary_range']) ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="job_type" class="form-label fw-bold">
                                    <i class="fas fa-briefcase me-1"></i>Job Type <span class="text-danger">*</span>
                                </label>
                                <select id="job_type" name="job_type" class="form-select" required>
                                    <option value="Full-time" <?= $job['job_type'] === 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                                    <option value="Part-time" <?= $job['job_type'] === 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                                    <option value="Contract" <?= $job['job_type'] === 'Contract' ? 'selected' : '' ?>>Contract</option>
                                    <option value="Internship" <?= $job['job_type'] === 'Internship' ? 'selected' : '' ?>>Internship</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="requirements" class="form-label fw-bold">
                                <i class="fas fa-check-circle me-1"></i>Requirements
                            </label>
                            <textarea id="requirements" name="requirements" class="form-control" rows="5"><?= htmlspecialchars($job['requirements']) ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="deadline_date" class="form-label fw-bold">
                                <i class="fas fa-hourglass-end me-1"></i>Application Deadline
                            </label>
                            <input type="date" id="deadline_date" name="deadline_date" class="form-control" 
                                   value="<?= htmlspecialchars($job['deadline_date'] ?? '') ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Update Job
                            </button>
                            <a href="admin_manage_jobs.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
