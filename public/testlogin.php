<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['is_admin']  = ($user['is_admin'] == 1);

        if ($_SESSION['is_admin']) {
            header('Location: http://localhost/projects/job tracker/admin_pages/admin_dashboard.php');
        } else {
            header('Location: http://localhost/projects/job tracker/user/user_dashboard.php');
        }
        exit;
    }

    // Debug info
    $error = 'Login failed.<br>';
    if (!$user) {
        $error .= 'No user found with that email.<br>';
    } else {
        $error .= 'User found. Password check: ' . (password_verify($pass, $user['password']) ? 'PASS' : 'FAIL') . '<br>';
        $error .= 'Hash in DB: ' . htmlspecialchars($user['password']);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white"><h5 class="mb-0">Test Login</h5></div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="admin@jobtracker.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
