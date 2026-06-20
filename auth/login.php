<?php
session_start();
require_once "../auth/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!$database) {
        $error = "Database connection failed!";
    } else {
        $user = $database->get('users', '*', ['username' => $username]);
    }

    if ($user) {
        if ($password === $user['password']) {
            session_regenerate_id(true);
            $_SESSION['username'] = $user['username'];
            // Redirect by role
            if ($user['role'] === 'admin') {
                header("Location: ../admin/");
            } elseif ($user['role'] === 'employer') {
                header("Location: ../employer/");
            } else {
                header("Location: ../index.php");
            }
            exit();
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Không tìm thấy người dùng!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            background: url('../assets/img/logo/login.jpg') center center/cover no-repeat; 
            display: flex;             
            justify-content: center;
            align-items: center;
        }
        .auth-box {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.9);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        .auth-box h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>Login</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group mb-3">
                <label>Username</label>
                <input type="text" name="username" required class="form-control">
            </div>
            <div class="form-group mb-3">
                <label>Password</label>
                <input type="password" name="password" required class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded">Login</button>
            <p class="text-center mt-3" style="color:#333;">
                Don’t have an account?
                <a href="register.php" style="color:blue; margin-left:5px;">Register</a>
            </p>
        </form>
    </div>
</body>
</html>
