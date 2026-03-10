<!-- Footer -->
<footer class="py-5 mt-5" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #cbd5e1;">
  <div class="container">
    <div class="row g-4">

      <!-- Brand & Description -->
      <div class="col-md-4">
        <div class="d-flex align-items-center mb-3">
          <span class="me-2 fs-3 text-primary"><i class="fas fa-briefcase"></i></span>
          <h5 class="mb-0 fw-bold text-white">Job Tracker</h5>
        </div>
        <p class="small mb-0" style="color:#94a3b8; line-height:1.7;">
          Your gateway to career opportunities. Track your job applications efficiently and land your dream job.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4">
        <h6 class="text-white fw-semibold mb-3 text-uppercase" style="letter-spacing:1px; font-size:.8rem;">Quick Links</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2">
            <a href="<?= (strpos($_SERVER['PHP_SELF'], '/public/') !== false) ? 'home.php' : '../public/home.php' ?>" class="text-decoration-none footer-link-nav">
              <i class="fas fa-home me-2 text-primary"></i>Home
            </a>
          </li>
          <li class="mb-2">
            <a href="<?= (strpos($_SERVER['PHP_SELF'], '/public/') !== false) ? 'home.php' : '../public/home.php' ?>" class="text-decoration-none footer-link-nav">
              <i class="fas fa-search me-2 text-primary"></i>Browse Jobs
            </a>
          </li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li class="mb-2">
              <a href="<?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? '../admin_pages/admin_dashboard.php' : '../user/user_dashboard.php' ?>" class="text-decoration-none footer-link-nav">
                <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard
              </a>
            </li>
          <?php else: ?>
            <li class="mb-2">
              <a href="<?= (strpos($_SERVER['PHP_SELF'], '/public/') !== false) ? 'login.php' : '../public/login.php' ?>" class="text-decoration-none footer-link-nav">
                <i class="fas fa-sign-in-alt me-2 text-primary"></i>Login
              </a>
            </li>
            <li class="mb-2">
              <a href="<?= (strpos($_SERVER['PHP_SELF'], '/public/') !== false) ? 'register.php' : '../public/register.php' ?>" class="text-decoration-none footer-link-nav">
                <i class="fas fa-user-plus me-2 text-primary"></i>Register
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Contact Us -->
      <div class="col-md-4">
        <h6 class="text-white fw-semibold mb-3 text-uppercase" style="letter-spacing:1px; font-size:.8rem;">Contact Us</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-3 d-flex align-items-start gap-2">
            <i class="fas fa-envelope mt-1 text-primary" style="font-size:.85rem; min-width:14px;"></i>
            <a href="mailto:info@jobtracker.com" class="footer-link-nav" style="font-size:.875rem;">info@jobtracker.com</a>
          </li>
          <li class="mb-3 d-flex align-items-start gap-2">
            <i class="fas fa-phone mt-1 text-primary" style="font-size:.85rem; min-width:14px;"></i>
            <a href="tel:+15551234567" class="footer-link-nav" style="font-size:.875rem;">+1 (555) 123-4567</a>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="fas fa-map-marker-alt mt-1 text-primary" style="font-size:.85rem; min-width:14px;"></i>
            <span style="color:#94a3b8; font-size:.875rem; line-height:1.6;">123 Job Street,<br>Career City</span>
          </li>
        </ul>
      </div>

    </div>

    <hr style="border-color:#334155; margin: 2rem 0 1.5rem;">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <p class="mb-0 small" style="color:#64748b;">&copy; <?= date('Y') ?> Job Tracker. All rights reserved.</p>
      <p class="mb-0 small" style="color:#64748b;">Connecting talent with opportunities</p>
    </div>
  </div>
</footer>

<style>
.footer-link-nav { color: #94a3b8 !important; transition: color 0.2s; text-decoration: none; }
.footer-link-nav:hover { color: #60a5fa !important; }
</style>

<!-- Bootstrap JavaScript -->
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>

<!-- Dark Mode Script -->
<script>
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

</body>
</html>
