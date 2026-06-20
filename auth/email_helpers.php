<?php
require_once __DIR__ . "/PHPMailer.php";
require_once __DIR__ . "/email_config.php";

function generateVerificationToken() {
    return bin2hex(random_bytes(32));
}

function sendVerificationEmail($userId, $email, $username) {
    global $database;
    if (!$database) return ['success' => false, 'message' => 'Database connection failed'];
    
    // Generate verification token
    $token = generateVerificationToken();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . VERIFICATION_EXPIRY_HOURS . ' hours'));
    
    // Save verification record
    $database->insert('email_verifications', [
        'user_id' => $userId,
        'token' => $token,
        'email' => $email,
        'expires_at' => $expiresAt
    ]);
    
    // Create verification link
    $verificationLink = BASE_URL . "/auth/verify_email.php?token=" . $token;
    
    // Email content
    $subject = "Verify Your JobHive Account";
    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
            .button { display: inline-block; background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
            .footer { text-align: center; margin-top: 20px; color: #6c757d; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Welcome to JobHive!</h1>
            </div>
            <div class='content'>
                <h2>Hello " . htmlspecialchars($username) . "!</h2>
                <p>Thank you for registering with JobHive. To complete your registration and activate your account, please click the button below to verify your email address:</p>
                
                <div style='text-align: center;'>
                    <a href='" . $verificationLink . "' class='button'>Verify Email Address</a>
                </div>
                
                <p>Or copy and paste this link into your browser:</p>
                <p style='word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 4px; font-family: monospace;'>" . $verificationLink . "</p>
                
                <p><strong>Important:</strong> This verification link will expire in " . VERIFICATION_EXPIRY_HOURS . " hours.</p>
                
                <p>If you didn't create an account with JobHive, please ignore this email.</p>
            </div>
            <div class='footer'>
                <p>This is an automated message from JobHive. Please do not reply to this email.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send email
    $mail = new PHPMailer();
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress($email, $username);
    $mail->Subject($subject);
    $mail->Body($body);
    $mail->isHTML(true);
    
    $result = $mail->send();
    
    if ($result) {
        return [
            'success' => true,
            'message' => 'Verification email sent successfully!',
            'token' => $token
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Failed to send verification email: ' . $mail->ErrorInfo()
        ];
    }
}

function verifyEmailToken($token) {
    global $database;
    if (!$database) return ['success' => false, 'message' => 'Database connection failed'];
    
    // Find verification record
    $verification = $database->get('email_verifications', '*', [
        'token' => $token,
        'verified_at' => null
    ]);
    
    if (!$verification) {
        return [
            'success' => false,
            'message' => 'Invalid or already used verification token.'
        ];
    }
    
    // Check if token is expired
    if (strtotime($verification['expires_at']) < time()) {
        return [
            'success' => false,
            'message' => 'Verification token has expired. Please request a new one.'
        ];
    }
    
    // Update user as verified
    $database->update('users', [
        'email_verified' => 1
    ], [
        'id' => $verification['user_id']
    ]);
    
    // Mark verification as used
    $database->update('email_verifications', [
        'verified_at' => date('Y-m-d H:i:s')
    ], [
        'id' => $verification['id']
    ]);
    
    return [
        'success' => true,
        'message' => 'Email verified successfully! You can now log in.',
        'user_id' => $verification['user_id']
    ];
}

function resendVerificationEmail($email) {
    global $database;
    if (!$database) return ['success' => false, 'message' => 'Database connection failed'];
    
    // Find user by email
    $user = $database->get('users', ['id', 'username', 'email_verified'], ['email' => $email]);
    
    if (!$user) {
        return [
            'success' => false,
            'message' => 'No account found with this email address.'
        ];
    }
    
    if ($user['email_verified']) {
        return [
            'success' => false,
            'message' => 'This email is already verified.'
        ];
    }
    
    // Delete old verification tokens for this user
    $database->delete('email_verifications', ['user_id' => $user['id']]);
    
    // Send new verification email
    return sendVerificationEmail($user['id'], $email, $user['username']);
}
?>
