<?php
session_start();
require_once __DIR__ . '/../auth/helpers.php';
require_role('employer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$user = current_user();
$appId = isset($_POST['application_id']) ? intval($_POST['application_id']) : 0;
if ($appId <= 0) {
    http_response_code(400);
    echo 'Invalid application id';
    exit;
}

$app = $database->get('applications', ['id','job_id','interviewed'], ['id' => $appId]);
if (!$app) {
    http_response_code(404);
    echo 'Not found';
    exit;
}

$job = $database->get('jobs', ['id','posted_by_user_id'], ['id' => $app['job_id']]);
if (!$job || $job['posted_by_user_id'] != $user['id']) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$newVal = $app['interviewed'] ? 0 : 1;
$database->update('applications', [
    'interviewed' => $newVal,
    'interviewed_at' => $newVal ? date('Y-m-d H:i:s') : null,
], ['id' => $appId]);

$redirect = 'applicants.php';
if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER']) {
    $redirect = $_SERVER['HTTP_REFERER'];
}
header('Location: ' . $redirect);
