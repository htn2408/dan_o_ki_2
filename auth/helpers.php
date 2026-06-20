<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/db.php";

function current_user() {
    if (empty($_SESSION['username'])) return null;
    global $database;
    if (!$database) return null;
    return $database->get('users', ['id','username','email','role','company_id'], ['username' => $_SESSION['username']]);
}

function require_login() {
    if (empty($_SESSION['username'])) {
        // Determine the correct path based on current location
        $scriptPath = $_SERVER['SCRIPT_NAME'];
        if (strpos($scriptPath, '/auth/') !== false) {
            header("Location: login.php");
        } elseif (strpos($scriptPath, '/seeker/') !== false || strpos($scriptPath, '/employer/') !== false || strpos($scriptPath, '/admin/') !== false) {
            header("Location: ../auth/login.php");
        } else {
            header("Location: auth/login.php");
        }
        exit();
    }
}

function require_role($role) {
    require_login();
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        http_response_code(403);
        echo "Forbidden";
        exit();
    }
}

function require_any_role($roles) {
    require_login();
    $user = current_user();
    if (!$user || !in_array($user['role'], (array)$roles, true)) {
        http_response_code(403);
        echo "Forbidden";
        exit();
    }
}
?>


