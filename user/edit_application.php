<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('public/login.php'));
    exit;
}
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    exit;
}

require_once '../config/db.php';

$app_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$app_id) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

// Fetch application - must belong to this user and be Pending
$stmt = $pdo->prepare('
    SELECT ja.*, jv.job_title, jv.company_name
    FROM job_applications ja
    JOIN job_vacancies jv ON ja.job_vacancy_id = jv.id
    WHERE ja.id = ? AND ja.user_id = ?
');
$stmt->execute([$app_id, $_SESSION['user_id']]);
$application = $stmt->fetch();

if (!$application) {
    header('Location: ' . base_url('user/user_dashboard.php'));
    exit;
}

// Only allow editing Pending applications
if ($application['status'] !== 'Pending') {
    $_SESSION['error'] = 'Only pending applications can be edited.';
    header('Location: ' . base_url('user/view_application.php?id=' . $app_id));
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    if (empty($cover_letter) || strlen($cover_letter) < 50) {
        $error = 'Cover letter must be at least 50 characters.';
    } else {
        $stmt = $pdo->prepare('UPDATE job_applications SET cover_letter = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$cover_letter, $app_id, $_SESSION['user_id']]);
        $_SESSION['success'] = 'Application updated successfully!';
        header('Location: ' . base_url('user/view_application.php?id=' . $app_id));
        exit;
    }
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-3">
                <a href="view_application.php?id=<?= $app_id ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Application
                </a>
            </div>
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Application — <?= htmlspecialchars($application['job_title']) ?></h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Cover Letter <span class="text-danger">*</span></label>
                            <textarea name="cover_letter" class="form-control" rows="10" required><?= htmlspecialchars($application['cover_letter']) ?></textarea>
                            <small class="text-muted">Minimum 50 characters</small>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <a href="view_application.php?id=<?= $app_id ?>" class="btn btn-outline-secondary">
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
