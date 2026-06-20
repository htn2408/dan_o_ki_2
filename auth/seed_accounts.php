<?php
require_once __DIR__ . "/db.php";

function create_user_if_missing($database, $username, $email, $password, $role) {
    if ($database->has('users', ['OR' => ['username' => $username, 'email' => $email]])) {
        echo "User exists: $username\n";
        return;
    }
    $database->insert('users', [
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role
    ]);
    echo "Created $role: $username / $email\n";
}

create_user_if_missing($database, 'admin', 'admin@example.com', 'Admin123!', 'admin');
create_user_if_missing($database, 'employer1', 'employer1@example.com', 'Employer123!', 'employer');

echo "Done.\n";
?>


