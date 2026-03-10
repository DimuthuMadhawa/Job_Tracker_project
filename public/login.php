<?php
// Start session
session_start();
require_once '../config/db.php';

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
    } else {
        header('Location: ' . base_url('user/user_dashboard.php'));
    }
    exit;
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($email) || empty($pass)) {
        $error = 'Please fill in all fields.';
    } else {
        // Check if user exists
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // Verify password
        if ($user && password_verify($pass, $user['password'])) {
            // Login successful - set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = isset($user['is_admin']) && $user['is_admin'] == 1;
            
            // Redirect based on role
            if ($_SESSION['is_admin']) {
                header('Location: ' . base_url('admin_pages/admin_dashboard.php'));
            } else {
                header('Location: ' . base_url('user/user_dashboard.php'));
            }
            exit;
        }
        
        $error = 'Wrong email or password.';
    }
}
?>

<?php require_once '../includes/header.php'; ?>
<div class='container mt-4 mb-5'>
<div class='row justify-content-center mt-5'>
  <div class='col-md-5'>
    <div class='card shadow-sm'>
      <div class='card-header bg-primary text-white'>
        <h5 class='mb-0'>
          <i class='fas fa-sign-in-alt me-2'></i>Sign In
        </h5>
      </div>
      <div class='card-body'>
        
        <?php if ($error): ?>
          <div class='alert alert-danger'>
            <i class='fas fa-exclamation-circle me-2'></i><?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        
        <form method='POST'>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Email Address</label>
            <input type='email' name='email' class='form-control' 
                   placeholder='your@email.com' required autofocus>
          </div>
          
          <div class='mb-3'>
            <label class='form-label fw-bold'>Password</label>
            <input type='password' name='password' class='form-control' 
                   placeholder='Enter your password' required>
          </div>
          
          <button type='submit' class='btn btn-primary w-100 btn-lg'>
            <i class='fas fa-sign-in-alt me-2'></i>Sign In
          </button>
        </form>
        
        <hr class='my-3'>
        
        <p class='text-center mb-0'>
          Don't have an account? 
          <a href='register.php' class='fw-bold'>Register as User</a>
        </p>
        
        <p class='text-center text-muted small mt-2 mb-0'>
          <i class='fas fa-info-circle me-1'></i>
          Admin accounts are managed by the website owner
        </p>
      </div>
    </div>
  </div>
</div>

</div><!-- /container -->
<?php require_once '../includes/footer.php'; ?>