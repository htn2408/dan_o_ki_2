<?php
require_once __DIR__ . "/email_helpers.php";

$message = '';
$messageType = 'info';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $message = "Please enter your email address.";
        $messageType = 'danger';
    } else {
        $result = resendVerificationEmail($email);
        
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
        } else {
            $message = $result['message'];
            $messageType = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resend Verification Email</title>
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
        <h2>Resend Verification Email</h2>
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group mb-3">
                <label>Email Address</label>
                <input type="email" name="email" required class="form-control" placeholder="Enter your email address">
            </div>
            <button type="submit" class="btn btn-success w-100 rounded">Resend Verification Email</button>
            <p class="text-center mt-3" style="color:#333;">
                Remember your password?
                <a href="login.php" style="color:blue; margin-left:5px;">Login</a>
            </p>
            <p class="text-center mt-2" style="color:#333;">
                Don't have an account?
                <a href="register.php" style="color:green; margin-left:5px;">Register</a>
            </p>
        </form>
    </div>
</body>
</html>
