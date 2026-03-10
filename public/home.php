<?php
// PUBLIC LANDING PAGE - No login required
// Users can view all job vacancies but cannot apply without registration
session_start();
require_once '../config/db.php';

// Check if user is already logged in
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

// Redirect logged in users to their respective dashboards
if ($isLoggedIn) {
    if ($isAdmin) {
        header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    } else {
        header('Location: ' . base_url('user/user_dashboard.php'));
    }
    exit;
}

// Get search parameters
$search = trim($_GET['search'] ?? '');
$location = trim($_GET['location'] ?? '');
$jobType = $_GET['job_type'] ?? '';

// Build SQL query with filters
$sql = "SELECT jv.*, u.name as admin_name 
        FROM job_vacancies jv 
        LEFT JOIN users u ON jv.admin_id = u.id 
        WHERE jv.is_active = 1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (jv.company_name LIKE ? OR jv.job_title LIKE ? OR jv.job_description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if (!empty($location)) {
    $sql .= " AND jv.location LIKE ?";
    $params[] = "%$location%";
}

if (!empty($jobType)) {
    $sql .= " AND jv.job_type = ?";
    $params[] = $jobType;
}

$sql .= " ORDER BY jv.posted_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Tracker - Find Your Dream Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <!-- Apply saved theme BEFORE render to prevent flash -->
    <script>
      (function() {
        var t = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', t);
      })();
    </script>

    <style>
        /* ============================================
           HERO SECTION - Full self-contained styles
           Overrides style.css hero to fix blank display
        ============================================ */
        .hero-animated {
            position: relative !important;
            min-height: 380px !important;
            display: flex !important;
            align-items: center !important;
            overflow: hidden !important;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 40%, #0891b2 70%, #0f172a 100%) !important;
        }
        /* Suppress conflicting pseudo-elements from style.css */
        .hero-animated::before, .hero-animated::after {
            display: none !important;
            content: none !important;
        }
        .hero-overlay {
            position: absolute !important;
            top: 0 !important; left: 0 !important;
            right: 0 !important; bottom: 0 !important;
            background: rgba(0,0,0,0.45) !important;
            z-index: 1 !important;
        }
        .floating-icons {
            position: absolute !important;
            top: 0 !important; left: 0 !important;
            width: 100% !important; height: 100% !important;
            pointer-events: none !important;
            z-index: 2 !important;
            overflow: hidden !important;
        }
        .floating-icon {
            position: absolute !important;
            color: rgba(255,255,255,0.15) !important;
            font-size: 2.5rem !important;
            animation: heroFloat 12s ease-in-out infinite !important;
        }
        .floating-icon:nth-child(1){left:5%;top:20%;animation-delay:0s;animation-duration:10s}
        .floating-icon:nth-child(2){left:15%;top:60%;animation-delay:2s;animation-duration:14s}
        .floating-icon:nth-child(3){left:28%;top:30%;animation-delay:4s;animation-duration:11s}
        .floating-icon:nth-child(4){left:42%;top:70%;animation-delay:1s;animation-duration:13s}
        .floating-icon:nth-child(5){left:57%;top:15%;animation-delay:3s;animation-duration:9s}
        .floating-icon:nth-child(6){left:70%;top:55%;animation-delay:0.5s;animation-duration:15s}
        .floating-icon:nth-child(7){left:82%;top:35%;animation-delay:5s;animation-duration:12s}
        .floating-icon:nth-child(8){left:92%;top:75%;animation-delay:2.5s;animation-duration:10s}
        @keyframes heroFloat {
            0%,100%{transform:translateY(0) rotate(0deg);opacity:.15}
            25%{transform:translateY(-15px) rotate(5deg);opacity:.25}
            50%{transform:translateY(-30px) rotate(-5deg);opacity:.20}
            75%{transform:translateY(-15px) rotate(3deg);opacity:.25}
        }
        .floating-icon.pulse{animation:heroPulse 3s ease-in-out infinite !important}
        @keyframes heroPulse{
            0%,100%{transform:scale(1);opacity:.15}
            50%{transform:scale(1.2);opacity:.30}
        }
        .hero-content{
            position:relative !important;
            z-index:10 !important;
        }
        .hero-animated .hero-content h1,
        .hero-animated .hero-content p,
        .hero-animated .hero-content .lead{
            color:#ffffff !important;
            text-shadow:1px 2px 8px rgba(0,0,0,0.5) !important;
        }
        .footer-link{color:#94a3b8 !important;transition:color 0.2s}
        .footer-link:hover{color:#60a5fa !important}
        .hover-shadow{transition:transform .3s ease,box-shadow .3s ease}
        .hover-shadow:hover{transform:translateY(-5px);box-shadow:0 .5rem 1.5rem rgba(0,0,0,.2) !important}
        /* ============================================
           DARK MODE - Home page specific overrides
        ============================================ */
        [data-theme="dark"] body {
            background-color: #0F172A !important;
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .navbar {
            background-color: #1E293B !important;
        }
        [data-theme="dark"] .card {
            background-color: #1E293B !important;
            border-color: #334155 !important;
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .card-header {
            background-color: rgba(255,255,255,0.05) !important;
            border-color: #334155 !important;
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .card-header.bg-light {
            background-color: #1e293b !important;
        }
        [data-theme="dark"] .card-header.bg-primary {
            background-color: #1d4ed8 !important;
        }
        [data-theme="dark"] .card-body,
        [data-theme="dark"] .card-text,
        [data-theme="dark"] .card h5,
        [data-theme="dark"] .card h6,
        [data-theme="dark"] .card strong,
        [data-theme="dark"] .card p {
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .card small,
        [data-theme="dark"] .card .text-muted {
            color: #94A3B8 !important;
        }
        [data-theme="dark"] .card.bg-primary {
            background-color: #1e3a8a !important;
        }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #1E293B !important;
            border-color: #334155 !important;
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .form-control::placeholder {
            color: #64748B !important;
        }
        [data-theme="dark"] .form-label {
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] h3.fw-bold {
            color: #F1F5F9 !important;
        }
        [data-theme="dark"] .border-top {
            border-color: #334155 !important;
        }
        [data-theme="dark"] .border-end {
            border-color: #334155 !important;
        }
        [data-theme="dark"] .btn-outline-secondary {
            color: #94A3B8 !important;
            border-color: #334155 !important;
        }
        [data-theme="dark"] .alert-warning {
            background-color: rgba(217,119,6,0.2) !important;
            border-color: #d97706 !important;
            color: #fcd34d !important;
        }
        [data-theme="dark"] .alert-warning strong,
        [data-theme="dark"] .alert-warning i {
            color: #fcd34d !important;
        }
        [data-theme="dark"] .alert-warning .alert-link {
            color: #93c5fd !important;
        }
        /* Dark mode theme toggle icon fix */
        [data-theme="dark"] #themeToggle .fa-moon::before {
            content: "\f185"; /* sun icon */
        }
    </style>
</head>
<body>

<!-- Navigation Bar - Mobile Responsive -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-bold fs-4" href="home.php">
            <i class="fas fa-briefcase me-2"></i>Job Tracker
        </a>
        
        <!-- Mobile Menu Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Collapsible Navigation Content -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <button id="themeToggle" class="btn btn-outline-light btn-sm my-1 mx-1">
                        <i class="fas fa-moon"></i>
                    </button>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="btn btn-light my-1 mx-1">
                        <i class="fas fa-sign-in-alt me-1"></i>Sign In
                    </a>
                </li>
                <li class="nav-item">
                    <a href="register.php" class="btn btn-outline-light my-1 mx-1">
                        <i class="fas fa-user-plus me-1"></i>Register as User
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section with Animated Job Icons Background -->
<div class="hero-animated text-white py-5">
    <!-- Gradient overlay for better text readability -->
    <div class="hero-overlay"></div>
    
    <!-- Floating job-related icons -->
    <div class="floating-icons">
        <div class="floating-icon"><i class="fas fa-briefcase"></i></div>
        <div class="floating-icon"><i class="fas fa-laptop-code"></i></div>
        <div class="floating-icon"><i class="fas fa-user-tie"></i></div>
        <div class="floating-icon"><i class="fas fa-chart-line"></i></div>
        <div class="floating-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="floating-icon"><i class="fas fa-handshake"></i></div>
        <div class="floating-icon"><i class="fas fa-rocket"></i></div>
        <div class="floating-icon pulse"><i class="fas fa-star"></i></div>
    </div>
    
    <!-- Hero content -->
    <div class="container text-center hero-content">
        <h1 class="display-3 fw-bold mb-3">
            <i class="fas fa-rocket me-3"></i>Find Your Dream Job Today
        </h1>
        <p class="lead mb-4 fs-4">Browse <?= count($jobs) ?> available job opportunities from top companies</p>
        <div class="alert alert-warning d-inline-block shadow">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Want to apply?</strong> Please 
            <a href="register.php" class="alert-link fw-bold text-decoration-underline">register as a user</a>
             to submit job applications!
        </div>
    </div>
</div>

<div class="container my-5">
    
    <!-- Search and Filter Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Search & Filter Jobs</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="fas fa-search me-1"></i>Search Keywords
                    </label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Job title, company, skills..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-map-marker-alt me-1"></i>Location
                    </label>
                    <input type="text" name="location" class="form-control" 
                           placeholder="City, state, country..." value="<?= htmlspecialchars($location) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-briefcase me-1"></i>Job Type
                    </label>
                    <select name="job_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="Full-time" <?= $jobType === 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                        <option value="Part-time" <?= $jobType === 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                        <option value="Contract" <?= $jobType === 'Contract' ? 'selected' : '' ?>>Contract</option>
                        <option value="Internship" <?= $jobType === 'Internship' ? 'selected' : '' ?>>Internship</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="home.php" class="btn btn-outline-secondary">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            <i class="fas fa-list me-2 text-primary"></i>
            Available Jobs (<?= count($jobs) ?>)
        </h3>
    </div>

    <!-- Job Listings -->
    <?php if (empty($jobs)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h3 class="text-muted">No jobs found</h3>
            <p class="text-muted">Try adjusting your search filters or check back later for new opportunities</p>
            <a href="home.php" class="btn btn-primary">
                <i class="fas fa-redo me-1"></i>View All Jobs
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($jobs as $job): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm h-100 hover-shadow">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title text-primary fw-bold mb-0">
                                    <?= htmlspecialchars($job['job_title']) ?>
                                </h5>
                                <span class="badge bg-info"><?= htmlspecialchars($job['job_type']) ?></span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-building me-1"></i>
                                <?= htmlspecialchars($job['company_name']) ?>
                            </h6>
                            
                            <p class="card-text small flex-grow-1">
                                <?= htmlspecialchars(substr($job['job_description'], 0, 150)) ?>...
                            </p>
                            
                            <div class="border-top pt-3 mb-3">
                                <div class="row text-center small">
                                    <div class="col-6 border-end">
                                        <i class="fas fa-map-marker-alt text-danger d-block mb-1"></i>
                                        <strong><?= htmlspecialchars($job['location']) ?></strong>
                                    </div>
                                    <div class="col-6">
                                        <i class="fas fa-dollar-sign text-success d-block mb-1"></i>
                                        <strong><?= htmlspecialchars($job['salary_range']) ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="fas fa-calendar me-1"></i>
                                    Posted: <strong><?= date('M d, Y', strtotime($job['posted_date'])) ?></strong>
                                </small>
                                <?php if ($job['deadline_date']): ?>
                                    <small class="text-danger d-block">
                                        <i class="fas fa-hourglass-end me-1"></i>
                                        Deadline: <strong><?= date('M d, Y', strtotime($job['deadline_date'])) ?></strong>
                                    </small>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="../user/view_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>View Full Details
                                </a>
                                <a href="register.php" class="btn btn-success">
                                    <i class="fas fa-lock me-1"></i>Register to Apply
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Call to Action -->
        <div class="card bg-primary text-white shadow-lg mt-5">
            <div class="card-body text-center py-5">
                <i class="fas fa-user-plus fa-3x mb-3"></i>
                <h3 class="fw-bold mb-3">Ready to Start Your Career Journey?</h3>
                <p class="lead mb-4">Register now to apply for any of these amazing opportunities!</p>
                <a href="register.php" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-user-plus me-2"></i>Register as User
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Already have an account? Sign In
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
<!-- Footer -->

<script>
// Dark mode toggle
(function() {
  var t = localStorage.getItem('theme') || 'light';
  document.documentElement.setAttribute('data-theme', t);
})();
const root = document.documentElement;
const btn = document.getElementById('themeToggle');
if (btn) {
  const icon = btn.querySelector('i');
  const saved = localStorage.getItem('theme') || 'light';
  if (saved === 'dark') {
    icon.classList.replace('fa-moon', 'fa-sun');
    btn.setAttribute('title', 'Switch to Light Mode');
  }
  btn.addEventListener('click', () => {
    const current = root.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    if (next === 'dark') {
      icon.classList.replace('fa-moon', 'fa-sun');
      btn.setAttribute('title', 'Switch to Light Mode');
    } else {
      icon.classList.replace('fa-sun', 'fa-moon');
      btn.setAttribute('title', 'Switch to Dark Mode');
    }
  });
}
</script>

<?php require_once '../includes/footer.php'; ?>
