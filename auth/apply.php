<?php
require_once __DIR__ . '/helpers.php';
require_any_role(['seeker','employer','admin']); // allow logged-in users to apply; typically seekers

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$user = current_user();
$jobId = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$coverLetter = trim($_POST['cover_letter'] ?? '');

if ($jobId <= 0 || !$fullName || !$email) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

// Basic job existence check
$job = $database->get('jobs', ['id'], ['id' => $jobId]);
if (!$job) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Job not found']);
    exit;
}

// Handle CV upload
if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'CV file is required']);
    exit;
}

$allowedExts = ['pdf','doc','docx'];
$origName = $_FILES['cv']['name'];
$tmpPath = $_FILES['cv']['tmp_name'];
$ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
if (!in_array($ext, $allowedExts, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid file type']);
    exit;
}

$uploadsDir = __DIR__ . '/../uploads/cv';
if (!is_dir($uploadsDir)) {
    @mkdir($uploadsDir, 0777, true);
}

$safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '_', pathinfo($origName, PATHINFO_FILENAME));
$destName = $safeBase . '_' . time() . '.' . $ext;
$destPath = $uploadsDir . '/' . $destName;

if (!move_uploaded_file($tmpPath, $destPath)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to store file']);
    exit;
}

$relPath = 'uploads/cv/' . $destName; // relative path for links

$database->insert('applications', [
    'job_id' => $jobId,
    'seeker_user_id' => $user['id'] ?? null,
    'full_name' => $fullName,
    'email' => $email,
    'phone' => $phone ?: null,
    'cv_path' => $relPath,
    'cover_letter' => $coverLetter ?: null,
]);

echo json_encode(['ok' => true]);
