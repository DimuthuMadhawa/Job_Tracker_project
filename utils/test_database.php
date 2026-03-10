<?php
// Database Connection Test & Setup Verification
require_once 'config/db.php';

echo "<h2>Database Setup Verification</h2>";

// Check if users table exists
try {
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>✓ Users table exists</h3>";
    echo "<p><strong>Columns:</strong> " . implode(', ', $columns) . "</p>";
    
    if (in_array('is_admin', $columns)) {
        echo "<p style='color: green;'>✓ is_admin column exists!</p>";
    } else {
        echo "<p style='color: red;'>✗ is_admin column is MISSING!</p>";
        echo "<p><strong>Fix:</strong> Run this SQL command in phpMyAdmin:</p>";
        echo "<pre>ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0 AFTER password;</pre>";
    }
    
    // Check for admin user
    $admin_check = $pdo->query("SELECT * FROM users WHERE is_admin = 1")->fetch();
    if ($admin_check) {
        echo "<p style='color: green;'>✓ Admin user exists: " . htmlspecialchars($admin_check['email']) . "</p>";
    } else {
        echo "<p style='color: orange;'>⚠ No admin user found!</p>";
        echo "<p><strong>Fix:</strong> Run this SQL command in phpMyAdmin:</p>";
        echo "<pre>INSERT INTO users (name, email, password, is_admin) 
VALUES ('Admin', 'admin@jobtracker.com', '" . password_hash('Admin@123', PASSWORD_BCRYPT) . "', 1);</pre>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Check job_vacancies table
try {
    $stmt = $pdo->query("DESCRIBE job_vacancies");
    echo "<h3>✓ job_vacancies table exists</h3>";
    
    $count = $pdo->query("SELECT COUNT(*) FROM job_vacancies")->fetchColumn();
    echo "<p>Total jobs: $count</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ job_vacancies table missing: " . $e->getMessage() . "</p>";
}

// Check job_applications table
try {
    $stmt = $pdo->query("DESCRIBE job_applications");
    echo "<h3>✓ job_applications table exists</h3>";
    
    $count = $pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn();
    echo "<p>Total applications: $count</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ job_applications table missing: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Go to Login Page</a> | <a href='register.php'>Go to Register Page</a></p>";
?>
