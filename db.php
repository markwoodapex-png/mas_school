<?php
/**
 * IBIS Institutional Portal - Database Connection
 * Using PDO for secure and flexible database interactions.
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ibis_school');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password is empty

try {
    // Create a new PDO instance
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // Note: In production, you might want to suppress the "Connected" message.
    // echo "Institutional Database Connected Successfully.";

} catch (PDOException $e) {
    // Stop execution and display error if connection fails
    die("Institutional Connection Failed: " . $e->getMessage());
}
?>
