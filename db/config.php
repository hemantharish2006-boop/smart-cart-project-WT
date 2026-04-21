<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'smartcart');

$pdo = null;
try {
    // Port 8889 is standard for MAMP, adding it can help avoid socket issues
    // but typically localhost on MAMP works. If not, this error message will help us.
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Show a detailed error message to help the user debug
    die("<div style='background:#fee2e2; color:#b91c1c; padding:20px; border-radius:8px; font-family:sans-serif; margin:20px;'>
        <h2>Database Connection Failed</h2>
        <p><strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
        <hr>
        <h3>How to fix this in MAMP:</h3>
        <ol>
            <li>Make sure your MAMP servers (Apache & MySQL) are <strong>running</strong>.</li>
            <li>Go to <a href='http://localhost:8888/phpMyAdmin'>http://localhost:8888/phpMyAdmin</a>.</li>
            <li>Make sure you have created a database named exactly <strong><code>smartcart</code></strong>.</li>
            <li>Make sure you have imported the <code>setup.sql</code> file into the <code>smartcart</code> database.</li>
            <li>If MAMP is using a different port for MySQL, you may need to add it to DB_HOST.</li>
        </ol>
    </div>");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
