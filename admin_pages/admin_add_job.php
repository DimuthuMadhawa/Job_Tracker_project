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
    
    // Validation
    if (empty($company_name) || empty($job_title) || empty($job_description) || empty($location) || empty($job_type)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO job_vacancies 
                (admin_id, company_name, job_title, job_description, location, salary_range, job_type, requirements, posted_date, deadline_date, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, 1)
            ');
            
            $stmt->execute([
                $_SESSION['user_id'],
                $company_name,
                $job_title,
                $job_description,
                $location,
                $salary_range,
                $job_type,
                $requirements,
                $deadline_date ?: null
            ]);
            
            $_SESSION['success'] = 'Job vacancy posted successfully!';
            header('Location: ' . base_url('admin_pages/admin_manage_jobs.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to post job: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Job - Admin</title>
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
                <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Job Vacancy</h4>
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
                                       value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="job_title" class="form-label fw-bold">
                                    <i class="fas fa-briefcase me-1"></i>Job Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="job_title" name="job_title" class="form-control" 
                                       value="<?= htmlspecialchars($_POST['job_title'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="job_description" class="form-label fw-bold">
                                <i class="fas fa-file-alt me-1"></i>Job Description <span class="text-danger">*</span>
                            </label>
                            <textarea id="job_description" name="job_description" class="form-control" rows="6" required><?= htmlspecialchars($_POST['job_description'] ?? '') ?></textarea>
                            <small class="text-muted">Provide a detailed description of the role, responsibilities, and expectations.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="location" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt me-1"></i>Location <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="location" name="location" class="form-control" 
                                       placeholder="e.g., New York, NY" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="salary_range" class="form-label fw-bold">
                                    <i class="fas fa-dollar-sign me-1"></i>Salary Range
                                </label>
                                <input type="text" id="salary_range" name="salary_range" class="form-control" 
                                       placeholder="e.g., $50,000 - $70,000" value="<?= htmlspecialchars($_POST['salary_range'] ?? '') ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="job_type" class="form-label fw-bold">
                                    <i class="fas fa-briefcase me-1"></i>Job Type <span class="text-danger">*</span>
                                </label>
                                <select id="job_type" name="job_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="Full-time" <?= ($_POST['job_type'] ?? '') === 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                                    <option value="Part-time" <?= ($_POST['job_type'] ?? '') === 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                                    <option value="Contract" <?= ($_POST['job_type'] ?? '') === 'Contract' ? 'selected' : '' ?>>Contract</option>
                                    <option value="Internship" <?= ($_POST['job_type'] ?? '') === 'Internship' ? 'selected' : '' ?>>Internship</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="requirements" class="form-label fw-bold">
                                <i class="fas fa-check-circle me-1"></i>Requirements
                            </label>
                            <textarea id="requirements" name="requirements" class="form-control" rows="5"><?= htmlspecialchars($_POST['requirements'] ?? '') ?></textarea>
                            <small class="text-muted">List qualifications, skills, and experience needed.</small>
                        </div>

                        <div class="mb-4">
                            <label for="deadline_date" class="form-label fw-bold">
                                <i class="fas fa-hourglass-end me-1"></i>Application Deadline (Optional)
                            </label>
                            <input type="date" id="deadline_date" name="deadline_date" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['deadline_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> The job will be immediately active and visible to all users after posting.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Post Job Vacancy
                            </button>
                            <a href="admin_dashboard.php" class="btn btn-outline-secondary">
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
