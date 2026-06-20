<?php
require_once __DIR__ . "/db.php";

// Thông tin user thử nghiệm
$username = "tester";
$email = "tester@example.com";
$plainPassword = "Secret123!";

// Kiểm tra tồn tại
$exists = $database->has('users', [
    'OR' => [
        'username' => $username,
        'email' => $email
    ]
]);

if ($exists) {
    echo "User đã tồn tại: $username / $email\n";
    exit(0);
}

$hashed = password_hash($plainPassword, PASSWORD_DEFAULT);

$result = $database->insert('users', [
    'username' => $username,
    'email' => $email,
    'password' => $hashed
]);

if ($result && $result->rowCount() > 0) {
    echo "Đã thêm user thành công: $username ($email)\n";
    // In ra id mới tạo nếu cần
    $id = $database->id();
    echo "ID: $id\n";
} else {
    echo "Thêm user thất bại\n";
}
?>


