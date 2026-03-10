<?php 

$host = 'localhost';
$dbname = 'job_tracker';
$username = 'root';
$password = '';
$port = 3307;

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Safely read a GET parameter from the URL
if (!function_exists('get')) {
    function get(string $key, string $default = ''): string {
        return trim($_GET[$key] ?? $default);
    }
}

// Base URL helper - fixes 404s caused by space in folder name "job tracker"
if (!function_exists('base_url')) {
    function base_url(string $path = ''): string {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'];
        $parts    = explode('/', trim($_SERVER['SCRIPT_NAME'], '/'));
        $root     = [];
        foreach ($parts as $part) {
            $root[] = $part;
            if (strtolower(urldecode($part)) === 'job tracker') {
                break;
            }
        }
        return $protocol . '://' . $host . '/' . implode('/', $root) . '/' . ltrim($path, '/');
    }
}
?>