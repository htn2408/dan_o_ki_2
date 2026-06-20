<?php
// Simple script to create saved_jobs table
echo "<h1>Create Saved Jobs Table</h1>";

try {
    // Connect to database using mysqli
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "jobfinder";
    
    $conn = new mysqli($host, $user, $pass, $db);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "✅ Connected to database successfully<br>";
    
    // Create the table
    $sql = "CREATE TABLE IF NOT EXISTS `saved_jobs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `job_id` int(11) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `user_job` (`user_id`, `job_id`),
        KEY `idx_user_id` (`user_id`),
        KEY `idx_job_id` (`job_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Table 'saved_jobs' created successfully!<br>";
    } else {
        echo "❌ Error creating table: " . $conn->error . "<br>";
    }
    
    // Verify table exists
    $result = $conn->query("SHOW TABLES LIKE 'saved_jobs'");
    if ($result->num_rows > 0) {
        echo "✅ Table verification successful<br>";
        
        // Show table structure
        $structure = $conn->query("DESCRIBE saved_jobs");
        echo "<h3>Table Structure:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $structure->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Table verification failed<br>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='test_save_job.php'>Test Save Job Functionality</a><br>";
echo "<a href='jobs.php'>Go to Jobs Page</a>";
?>
