<?php
// Debug save job functionality
session_start();
require_once __DIR__ . '/auth/db.php';
require_once __DIR__ . '/auth/helpers.php';

echo "<h1>Debug Save Job Functionality</h1>";

// Test 1: Check session
echo "<h2>1. Session Check</h2>";
if (isset($_SESSION['username'])) {
    echo "✅ Session active: " . htmlspecialchars($_SESSION['username']) . "<br>";
} else {
    echo "❌ No session<br>";
    echo "<a href='auth/login.php'>Login here</a><br>";
}

// Test 2: Check user
echo "<h2>2. User Check</h2>";
$user = current_user();
if ($user) {
    echo "✅ User found: " . htmlspecialchars($user['username']) . " (ID: " . $user['id'] . ")<br>";
} else {
    echo "❌ No user found<br>";
}

// Test 3: Check database
echo "<h2>3. Database Check</h2>";
if (isset($database)) {
    echo "✅ Database connected<br>";
} else {
    echo "❌ Database not connected<br>";
}

// Test 4: Check saved_jobs table
echo "<h2>4. Saved Jobs Table Check</h2>";
try {
    $tables = $database->query("SHOW TABLES LIKE 'saved_jobs'")->fetchAll();
    if (count($tables) > 0) {
        echo "✅ saved_jobs table exists<br>";
        
        // Show table structure
        $structure = $database->query("DESCRIBE saved_jobs")->fetchAll();
        echo "Table structure:<br>";
        foreach ($structure as $column) {
            echo "- {$column['Field']}: {$column['Type']}<br>";
        }
    } else {
        echo "❌ saved_jobs table does not exist<br>";
        echo "<a href='create_saved_jobs_table.php'>Create table</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Error checking table: " . $e->getMessage() . "<br>";
}

// Test 5: Check jobs
echo "<h2>5. Jobs Check</h2>";
try {
    $jobCount = $database->count('jobs');
    echo "✅ Found {$jobCount} jobs in database<br>";
    
    if ($jobCount > 0) {
        $sampleJob = $database->get('jobs', ['id', 'title'], ['LIMIT' => 1]);
        echo "Sample job: ID {$sampleJob['id']} - " . htmlspecialchars($sampleJob['title']) . "<br>";
    }
} catch (Exception $e) {
    echo "❌ Error checking jobs: " . $e->getMessage() . "<br>";
}

// Test 6: Test save functionality
if ($user && isset($database)) {
    echo "<h2>6. Test Save Functionality</h2>";
    echo "<button onclick='testSaveJob()'>Test Save Job</button><br>";
    echo "<div id='testResult'></div>";
    
    // Show current saved jobs
    try {
        $savedJobs = $database->select('saved_jobs', [
            '[>]jobs' => ['job_id' => 'id']
        ], [
            'saved_jobs.id',
            'saved_jobs.job_id',
            'jobs.title'
        ], [
            'saved_jobs.user_id' => $user['id']
        ]);
        
        echo "<h3>Current Saved Jobs:</h3>";
        if (count($savedJobs) > 0) {
            foreach ($savedJobs as $saved) {
                echo "- Job ID {$saved['job_id']}: " . htmlspecialchars($saved['title']) . "<br>";
            }
        } else {
            echo "No saved jobs yet.<br>";
        }
    } catch (Exception $e) {
        echo "Error loading saved jobs: " . $e->getMessage() . "<br>";
    }
}
?>

<script>
function testSaveJob() {
    const resultDiv = document.getElementById('testResult');
    resultDiv.innerHTML = 'Testing...';
    
    const formData = new FormData();
    formData.append('job_id', '1'); // Test with job ID 1
    formData.append('action', 'save');
    
    fetch('auth/save_job.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text();
    })
    .then(text => {
        console.log('Response text:', text);
        try {
            const data = JSON.parse(text);
            if (data.ok) {
                resultDiv.innerHTML = '✅ ' + data.message;
            } else {
                resultDiv.innerHTML = '❌ Error: ' + data.error;
            }
        } catch (e) {
            resultDiv.innerHTML = '❌ Invalid JSON response: ' + text;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        resultDiv.innerHTML = '❌ Network error: ' + error.message;
    });
}
</script>
