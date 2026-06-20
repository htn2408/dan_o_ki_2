<?php
require_once __DIR__ . "/../vendor/autoload.php";

use Medoo\Medoo;

$host = "localhost";
$user = "root";
$db   = "jobfinder";

// Try different passwords in order
$passwords = [
    "12345678",   // Your original password
    "",           // Empty password
    "root",       // Common password
    "password",   // Common password
    "admin",      // Common password
    "123456",     // Common password
];

$database = null;
$conn = null;

// Try to connect with different passwords
foreach ($passwords as $pass) {
    try {
        // Try Medoo connection first
        $database = new Medoo([
            'database_type' => 'mysql',
            'database_name' => $db,
            'server'        => $host,
            'username'      => $user,
            'password'      => $pass,
            'charset'       => 'utf8mb4',
            'error'         => PDO::ERRMODE_EXCEPTION,
        ]);
        
        // If we get here, connection was successful
        break;
        
    } catch (Exception $e) {
        // Try next password
        continue;
    }
}

// If Medoo failed, try mysqli
if (!$database) {
    foreach ($passwords as $pass) {
        try {
            if (extension_loaded('mysqli')) {
                $conn = new mysqli($host, $user, $pass, $db);
                if (!$conn->connect_error) {
                    break;
                }
            }
        } catch (Exception $e) {
            continue;
        }
    }
}

// If still no connection, show error
if (!$database && !$conn) {
    die("
    <div style='padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>
        <h3 style='color: #721c24;'>Database Connection Failed</h3>
        <p style='color: #721c24;'>Cannot connect to MySQL database. Please check:</p>
        <ul style='color: #721c24;'>
            <li>XAMPP MySQL service is running</li>
            <li>Database 'jobfinder' exists</li>
            <li>MySQL root password is correct</li>
        </ul>
        <p style='color: #721c24;'>
            <strong>Try running:</strong> <a href='test_passwords.php'>test_passwords.php</a> to find the correct password
        </p>
    </div>
    ");
}
?>
