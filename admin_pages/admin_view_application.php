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

// Get application ID
$app_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$app_id) {
    header('Location: ' . base_url('admin_pages/admin_manage_applications.php'));
    exit;
}

// Fetch application details
$stmt = $pdo->prepare('
    SELECT ja.*, jv.job_title, jv.company_name, jv.admin_id, u.name as applicant_name, u.email as applicant_email
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    JOIN users u ON ja.user_id = u.id
    WHERE ja.id = ?
');
$stmt->execute([$app_id]);
$application = $stmt->fetch();

if (!$application || $application['admin_id'] != $_SESSION['user_id']) {
    header('Location: ' . base_url('admin_pages/admin_manage_applications.php'));
    exit;
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $admin_response = trim($_POST['admin_response'] ?? '');
    $interview_date = $_POST['interview_date'] ?? '';
    $interview_time = $_POST['interview_time'] ?? '';
    
    if (empty($status)) {
        $error = 'Please select a status.';
    } else {
        try {
            $stmt = $pdo->prepare('
                UPDATE job_applications 
                SET status = ?, admin_response = ?, interview_date = ?, interview_time = ?
                WHERE id = ?
            ');
            
            $stmt->execute([
                $status,
                $admin_response,
                $interview_date ?: null,
                $interview_time ?: null,
                $app_id
            ]);
            
            $_SESSION['success'] = 'Application updated successfully!';
            header('Location: ' . base_url('admin_pages/admin_manage_applications.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to update application: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - Admin</title>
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
                <a href="admin_manage_applications.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Applications
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Applicant Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Applicant Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> <?= htmlspecialchars($application['applicant_name']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($application['applicant_email']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Applied For:</strong> <?= htmlspecialchars($application['job_title']) ?></p>
                            <p><strong>Company:</strong> <?= htmlspecialchars($application['company_name']) ?></p>
                            <p><strong>Applied Date:</strong> <?= date('M d, Y', strtotime($application['applied_date'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Cover Letter</h5>
                </div>
                <div class="card-body">
                    <p style="white-space: pre-line;"><?= htmlspecialchars($application['cover_letter']) ?></p>
                </div>
            </div>

            <!-- Response Form -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-reply me-2"></i>Respond to Application</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-tasks me-1"></i>Status <span class="text-danger">*</span>
                            </label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="Pending" <?= $application['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Accepted" <?= $application['status'] === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                                <option value="Rejected" <?= $application['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                <option value="Interview Scheduled" <?= $application['status'] === 'Interview Scheduled' ? 'selected' : '' ?>>Interview Scheduled</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admin_response" class="form-label fw-bold">
                                <i class="fas fa-comment me-1"></i>Your Response/Feedback
                            </label>
                            <textarea id="admin_response" name="admin_response" class="form-control" rows="5" 
                                      placeholder="Provide feedback or next steps for the applicant..."><?= htmlspecialchars($application['admin_response']) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="interview_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar me-1"></i>Interview Date (Optional)
                                </label>
                                <input type="date" id="interview_date" name="interview_date" class="form-control" 
                                       value="<?= htmlspecialchars($application['interview_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="interview_time" class="form-label fw-bold">
                                    <i class="fas fa-clock me-1"></i>Interview Time (Optional)
                                </label>
                                <input type="time" id="interview_time" name="interview_time" class="form-control" 
                                       value="<?= htmlspecialchars($application['interview_time'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> The applicant will see the status and your response on their dashboard.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Update Application
                            </button>
                            <a href="admin_manage_applications.php" class="btn btn-outline-secondary">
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
