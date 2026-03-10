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
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($name) || empty($email) || empty($pass) || empty($confirmPass)) {
        $error = 'All fields are required.';
    } elseif ($pass !== $confirmPass) {
        $error = 'Passwords do not match.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email already exists
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$email]);
        
        if ($chk->fetch()) {
            $error = 'This email is already registered. Please sign in instead.';
        } else {
            // Hash password and create USER account (is_admin = 0 by default)
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 0)');
            $stmt->execute([$name, $email, $hash]);
            
            $success = 'Account created successfully! You can now sign in.';
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>
<div class='container mt-4 mb-5'>
<div class='row justify-content-center mt-5'>
  <div class='col-md-5'>
    <div class='card shadow-sm'>
      <div class='card-header bg-success text-white'>
        <h5 class='mb-0'>
          <i class='fas fa-user-plus me-2'></i>Register as User
        </h5>
      </div>
      <div class='card-body'>
        
        <?php if ($error): ?>
          <div class='alert alert-danger'>
            <i class='fas fa-exclamation-circle me-2'></i><?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
          <div class='alert alert-success'>
            <i class='fas fa-check-circle me-2'></i><?= $success ?>
            <br><a href='login.php' class='fw-bold'>Click here to sign in</a>
          </div>
        <?php endif; ?>
        
        <div class='alert alert-info'>
          <i class='fas fa-info-circle me-2'></i>
          <strong>User Registration Only</strong><br>
          <small>Admin accounts are managed by the website owner and cannot be registered publicly.</small>
        </div>
        
        <form method='POST'>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Full Name</label>
            <input type='text' name='name' class='form-control' 
                   placeholder='John Doe' required autofocus
                   value='<?= htmlspecialchars($_POST['name'] ?? '') ?>'>
          </div>
          
          <div class='mb-3'>
            <label class='form-label fw-bold'>Email Address</label>
            <input type='email' name='email' class='form-control' 
                   placeholder='your@email.com' required
                   value='<?= htmlspecialchars($_POST['email'] ?? '') ?>'>
          </div>
          
          <div class='mb-3'>
            <label class='form-label fw-bold'>Password</label>
            <input type='password' name='password' class='form-control' 
                   placeholder='Minimum 6 characters' required>
          </div>
          
          <div class='mb-3'>
            <label class='form-label fw-bold'>Confirm Password</label>
            <input type='password' name='confirm_password' class='form-control' 
                   placeholder='Re-enter your password' required>
            <div class='form-text'>
              <i class='fas fa-info-circle'></i> Must be at least 6 characters long
            </div>
          </div>
          
          <button type='submit' class='btn btn-success w-100 btn-lg'>
            <i class='fas fa-user-plus me-2'></i>Register as User
          </button>
        </form>
        
        <hr class='my-3'>
        
        <p class='text-center mb-0'>
          Already have an account? 
          <a href='login.php' class='fw-bold'>Sign in here</a>
        </p>
      </div>
    </div>
  </div>
</div>

</div><!-- /container -->
<?php require_once '../includes/footer.php'; ?>