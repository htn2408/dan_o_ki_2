<?php
require_once __DIR__ . "/email_helpers.php";

$message = '';
$messageType = 'info';

// Check if there's a message from registration
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $messageType = 'success';
} elseif (isset($_GET['token'])) {
    $token = $_GET['token'];
    $result = verifyEmailToken($token);
    
    if ($result['success']) {
        $message = $result['message'];
        $messageType = 'success';
    } else {
        $message = $result['message'];
        $messageType = 'danger';
    }
} else {
    $message = 'No verification token provided.';
    $messageType = 'danger';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - JobHive</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .verification-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
        }
        
        .verification-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 36px;
            color: white;
        }
        
        .verification-icon.success {
            background: #28a745;
        }
        
        .verification-icon.error {
            background: #dc3545;
        }
        
        .verification-icon.info {
            background: #007bff;
        }
        
        .verification-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }
        
        .verification-message {
            font-size: 16px;
            line-height: 1.6;
            color: #666;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom {
            background: #007bff;
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        .alert-custom {
            border-radius: 8px;
            border: none;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .alert-success-custom {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger-custom {
            background: #f8d7da;
            color: #721c24;
        }
        
        .alert-info-custom {
            background: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="verification-container">
        <?php if ($messageType === 'success'): ?>
            <div class="verification-icon success">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="verification-title">Email Verified!</h1>
            <div class="alert alert-success-custom alert-custom">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
            <p class="verification-message">
                Your account has been successfully verified. You can now log in and start using JobHive.
            </p>
            <a href="login.php" class="btn-custom btn-primary-custom">
                <i class="fas fa-sign-in-alt"></i> Go to Login
            </a>
            
        <?php elseif ($messageType === 'danger'): ?>
            <div class="verification-icon error">
                <i class="fas fa-times"></i>
            </div>
            <h1 class="verification-title">Verification Failed</h1>
            <div class="alert alert-danger-custom alert-custom">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
            <p class="verification-message">
                The verification link is invalid or has expired. Please try registering again or contact support.
            </p>
            <a href="register.php" class="btn-custom btn-primary-custom">
                <i class="fas fa-user-plus"></i> Register Again
            </a>
            
        <?php else: ?>
            <div class="verification-icon info">
                <i class="fas fa-envelope"></i>
            </div>
            <h1 class="verification-title">Email Verification</h1>
            <div class="alert alert-info-custom alert-custom">
                <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
            <p class="verification-message">
                Please check your email and click the verification link to activate your account.
            </p>
            <a href="login.php" class="btn-custom btn-primary-custom">
                <i class="fas fa-sign-in-alt"></i> Back to Login
            </a>
        <?php endif; ?>
    </div>
</body>
</html>
