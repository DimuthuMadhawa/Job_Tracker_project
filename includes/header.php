<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta http-equiv='X-UA-Compatible' content='IE=edge'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Job Tracker</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
  <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.css' rel='stylesheet'>
  <link href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../css/style.css' : 'css/style.css' ?>' rel='stylesheet'>
  <!-- Apply theme BEFORE render to prevent flash -->
  <script>
    (function() {
      var t = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body>

<!-- Navigation Bar -->
<nav class='navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow'>
  <div class='container-fluid px-3'>
    <a class='navbar-brand fw-bold fs-4' href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../public/home.php' : 'index.php' ?>'>
      <i class='fas fa-briefcase me-2'></i>Job Tracker
    </a>

    <button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#navbarContent' aria-controls='navbarContent' aria-expanded='false' aria-label='Toggle navigation'>
      <span class='navbar-toggler-icon'></span>
    </button>

    <div class='collapse navbar-collapse' id='navbarContent'>
      <ul class='navbar-nav ms-auto align-items-lg-center'>

        <!-- Dark Mode Toggle (always visible) -->
        <li class='nav-item'>
          <button id='themeToggle' class='btn btn-outline-light btn-sm my-1 mx-1' title='Toggle dark mode'>
            <i class='fas fa-moon'></i>
          </button>
        </li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
            <!-- Admin nav -->
            <li class='nav-item'>
              <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false) ? 'admin_dashboard.php' : '../admin_pages/admin_dashboard.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
                <i class='fas fa-tachometer-alt me-1'></i> Dashboard
              </a>
            </li>
            <li class='nav-item'>
              <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false) ? 'admin_manage_jobs.php' : '../admin_pages/admin_manage_jobs.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
                <i class='fas fa-briefcase me-1'></i> Jobs
              </a>
            </li>
            <li class='nav-item'>
              <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false) ? 'admin_analytics.php' : '../admin_pages/admin_analytics.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
                <i class='fas fa-chart-bar me-1'></i> Analytics
              </a>
            </li>
          <?php else: ?>
            <!-- User nav -->
            <li class='nav-item'>
              <a href='<?= (strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? 'user_dashboard.php' : '../user/user_dashboard.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
                <i class='fas fa-tachometer-alt me-1'></i> Dashboard
              </a>
            </li>
          <?php endif; ?>
          <li class='nav-item'>
            <span class='text-white d-none d-lg-block py-2 px-2'>
              <i class='fas fa-user me-1'></i><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
            </span>
          </li>
          <li class='nav-item'>
            <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../public/logout.php' : 'logout.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
              <i class='fas fa-sign-out-alt me-1'></i> Log Out
            </a>
          </li>
        <?php else: ?>
          <!-- Guest nav -->
          <li class='nav-item'>
            <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../public/login.php' : 'login.php' ?>' class='btn btn-light btn-sm my-1 mx-1'>
              <i class='fas fa-sign-in-alt me-1'></i> Log In
            </a>
          </li>
          <li class='nav-item'>
            <a href='<?= (strpos($_SERVER['PHP_SELF'], '/admin_pages/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../public/register.php' : 'register.php' ?>' class='btn btn-outline-light btn-sm my-1 mx-1'>
              <i class='fas fa-user-plus me-1'></i> Register
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

