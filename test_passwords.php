<?php
// Test different passwords for XAMPP MySQL
echo "<h1>Test MySQL Passwords</h1>";

$host = "localhost";
$user = "root";
$db   = "jobfinder";

$passwords = [
    "",           // Empty password
    "12345678",   // Your original password
    "root",       // Common password
    "password",   // Common password
    "admin",      // Common password
    "123456",     // Common password
    "mysql",      // Common password
];

foreach ($passwords as $pass) {
    echo "<h2>Testing password: '" . ($pass === "" ? "EMPTY" : $pass) . "'</h2>";
    
    try {
        $conn = new mysqli($host, $user, $pass, $db);
        
        if ($conn->connect_error) {
            echo "❌ Connection failed: " . $conn->connect_error . "<br>";
        } else {
            echo "✅ Connection successful!<br>";
            
            // Test query
            $result = $conn->query("SELECT 1");
            if ($result) {
                echo "✅ Query test successful!<br>";
                
                // Check if jobfinder database exists
                $result = $conn->query("SHOW DATABASES LIKE 'jobfinder'");
                if ($result && $result->num_rows > 0) {
                    echo "✅ jobfinder database exists!<br>";
                } else {
                    echo "❌ jobfinder database does not exist<br>";
                }
            } else {
                echo "❌ Query test failed<br>";
            }
            
            $conn->close();
            echo "<strong>🎉 This password works! Use: '$pass'</strong><br>";
            break; // Stop testing once we find a working password
        }
    } catch (Exception $e) {
        echo "❌ Exception: " . $e->getMessage() . "<br>";
    }
    
    echo "<hr>";
}
?>
