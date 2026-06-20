<?php
// Email Configuration for PHPMailer
// IMPORTANT: You MUST configure Gmail settings below for email verification to work!

// ========================================
// GMAIL SETUP INSTRUCTIONS:
// ========================================
// 1. Go to your Google Account settings
// 2. Enable 2-Factor Authentication (2FA)
// 3. Go to Security → 2-Step Verification → App passwords
// 4. Generate an App Password for "Mail"
// 5. Use that App Password (not your regular Gmail password) below
// 6. Update the email addresses below with your actual Gmail

// Gmail SMTP Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'toilanguyenphuong@gmail.com'); // ⚠️ CHANGE THIS TO YOUR GMAIL
define('SMTP_PASSWORD', 'dhkn pwgq qqyu txzy'); // ⚠️ CHANGE THIS TO YOUR APP PASSWORD
define('SMTP_FROM_EMAIL', 'toilanguyenphuong@gmail.com'); // ⚠️ CHANGE THIS TO YOUR GMAIL
define('SMTP_FROM_NAME', 'JobHive System');

// ========================================
// ALTERNATIVE: XAMPP Local Mail (Testing Only)
// ========================================
// Uncomment these lines ONLY for local testing without real email sending
/*
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 25);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@localhost');
define('SMTP_FROM_NAME', 'JobHive System');
*/

// Email verification settings
define('VERIFICATION_EXPIRY_HOURS', 24); // Link expires in 24 hours
define('BASE_URL', 'http://localhost/project--semester2'); // Change this to your domain

// ========================================
// TROUBLESHOOTING:
// ========================================
// If emails are not sending:
// 1. Check auth/email_log.txt for error messages
// 2. Verify Gmail App Password is correct
// 3. Ensure 2FA is enabled on Gmail
// 4. Check firewall/antivirus blocking SMTP
// 5. Try different SMTP port (465 for SSL, 587 for TLS)
?>
