<?php
// Enable error reporting temporarily to diagnose white screen issues
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Redirect to the new home page
session_start();

// Choose destination depending on session
$dest = 'home.php';
if (!empty($_SESSION['user_id'])) {
    $dest = (!empty($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 'admin_dashboard.php' : 'user_dashboard.php';
}

// Prefer header redirect when headers are not already sent
if (!headers_sent()) {
    header('Location: ' . $dest);
    exit;
}

// Fallback: output a simple HTML redirect so the user isn't left with a white page
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($dest, ENT_QUOTES); ?>">
    <title>Redirecting…</title>
    <style>body{font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;padding:2rem}</style>
    </head>
<body>
    <p>Redirecting to <a href="<?php echo htmlspecialchars($dest, ENT_QUOTES); ?>"><?php echo htmlspecialchars($dest, ENT_QUOTES); ?></a>. If you are not redirected automatically, click the link.</p>
</body>
</html>
