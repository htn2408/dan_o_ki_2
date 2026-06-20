<?php
session_start();
require_once __DIR__ . '/helpers.php';
require_login();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$user = current_user();
$jobId = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : ''; // 'save' or 'unsave'

if ($jobId <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid job ID']);
    exit;
}

if (!$user || !isset($user['id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'User not authenticated']);
    exit;
}

// Check if job exists
$job = $database->get('jobs', ['id'], ['id' => $jobId]);
if (!$job) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Job not found']);
    exit;
}

// Ensure saved_jobs table exists
try {
    $database->query("CREATE TABLE IF NOT EXISTS `saved_jobs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `job_id` int(11) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `user_job` (`user_id`, `job_id`),
        KEY `idx_user_id` (`user_id`),
        KEY `idx_job_id` (`job_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    exit;
}

if ($action === 'save') {
    // Save job
    try {
        $database->insert('saved_jobs', [
            'user_id' => $user['id'],
            'job_id' => $jobId
        ]);
        echo json_encode(['ok' => true, 'message' => 'Job saved successfully']);
    } catch (Exception $e) {
        // Check if it's a duplicate key error (job already saved)
        if (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'user_job') !== false) {
            echo json_encode(['ok' => true, 'message' => 'Job already saved']);
        } else {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to save job: ' . $e->getMessage()]);
        }
    }
} elseif ($action === 'unsave') {
    // Unsave job
    try {
        $result = $database->delete('saved_jobs', [
            'user_id' => $user['id'],
            'job_id' => $jobId
        ]);
        echo json_encode(['ok' => true, 'message' => 'Job unsaved successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to unsave job: ' . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid action']);
}
?>
