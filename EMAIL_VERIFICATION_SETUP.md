# Email Verification System Setup Guide

## Overview
The JobHive system now includes email verification functionality. New users must verify their email address before they can log in.

## Features
- ✅ Email verification required for new registrations
- ✅ Beautiful HTML email templates
- ✅ Resend verification email functionality
- ✅ Token expiration (24 hours)
- ✅ Existing users remain unaffected
- ✅ Professional verification pages

## Files Added/Modified

### New Files:
- `auth/email_config.php` - Email configuration
- `auth/PHPMailer.php` - Simple email sending class
- `auth/email_helpers.php` - Email verification functions
- `auth/verify_email.php` - Email verification page
- `auth/resend_verification.php` - Resend verification page

### Modified Files:
- `auth/register.php` - Now sends verification email
- `auth/login.php` - Checks email verification status
- Database schema updated with `email_verifications` table and `email_verified` column

## Configuration

### 1. Email Settings
Edit `auth/email_config.php`:

```php
// For Gmail SMTP (Recommended)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password'); // Use App Password
define('SMTP_FROM_EMAIL', 'your-email@gmail.com');
define('SMTP_FROM_NAME', 'JobHive System');

// Update BASE_URL to your domain
define('BASE_URL', 'http://localhost/project--semester2');
```

### 2. Gmail Setup (Recommended)
1. Enable 2-Factor Authentication on your Gmail account
2. Generate an App Password:
   - Go to Google Account settings
   - Security → 2-Step Verification → App passwords
   - Generate password for "Mail"
   - Use this password in `SMTP_PASSWORD`

### 3. Alternative: XAMPP Mail
For local testing, you can use XAMPP's built-in mail:

```php
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 25);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@localhost');
```

## How It Works

### Registration Flow:
1. User fills registration form
2. Account created with `email_verified = 0`
3. Verification email sent with unique token
4. User redirected to verification page
5. User clicks link in email
6. Account activated (`email_verified = 1`)
7. User can now log in

### Login Flow:
1. User enters credentials
2. System checks if email is verified
3. If not verified: Shows error message
4. If verified: Normal login process

### Resend Verification:
- Users can request new verification email
- Old tokens are invalidated
- New token generated and sent

## Database Schema

### New Table: `email_verifications`
```sql
CREATE TABLE email_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verified_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Modified Table: `users`
```sql
ALTER TABLE users ADD COLUMN email_verified TINYINT(1) DEFAULT 0;
```

## Testing

### For Development:
- Emails are logged to `auth/email_log.txt` instead of being sent
- Check the log file to see email content
- All verification links work normally

### For Production:
- Update `auth/PHPMailer.php` to use real SMTP
- Replace `mail()` function with actual SMTP sending
- Test with real email addresses

## Security Features

- ✅ Unique tokens (64 characters)
- ✅ Token expiration (24 hours)
- ✅ One-time use tokens
- ✅ SQL injection protection
- ✅ XSS protection in email content
- ✅ Secure token generation

## User Experience

### Email Template Features:
- Professional HTML design
- Responsive layout
- Clear call-to-action button
- Fallback text link
- Expiration notice
- Company branding

### Verification Page Features:
- Success/error states
- Clear messaging
- Navigation links
- Professional design
- Mobile responsive

## Troubleshooting

### Common Issues:

1. **Emails not sending:**
   - Check SMTP credentials
   - Verify Gmail App Password
   - Check firewall settings

2. **Verification links not working:**
   - Check BASE_URL configuration
   - Verify .htaccess rules
   - Check token expiration

3. **Database errors:**
   - Ensure tables were created
   - Check foreign key constraints
   - Verify user permissions

### Debug Mode:
Check `auth/email_log.txt` for email content and errors.

## Production Deployment

1. Update email configuration with real SMTP
2. Change BASE_URL to production domain
3. Enable real email sending in PHPMailer.php
4. Test with real email addresses
5. Monitor email delivery rates
6. Set up email monitoring/logging

## Support

For issues or questions:
1. Check email logs in `auth/email_log.txt`
2. Verify database schema
3. Test SMTP configuration
4. Check server error logs

---

**Note:** This system is designed to be secure and user-friendly. All existing users have been automatically verified to prevent login issues.
