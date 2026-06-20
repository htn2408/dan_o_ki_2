# Gmail SMTP Setup Guide for JobHive

## 🚨 IMPORTANT: Gmail Configuration Required

Để hệ thống email verification hoạt động, bạn **BẮT BUỘC** phải cấu hình Gmail SMTP. Hệ thống hiện tại chỉ log email vào file, không gửi thật.

## 📋 Bước 1: Cấu hình Gmail Account

### 1.1 Bật 2-Factor Authentication (2FA)
1. Đăng nhập vào [Google Account](https://myaccount.google.com/)
2. Vào **Security** (Bảo mật)
3. Tìm **2-Step Verification** (Xác minh 2 bước)
4. Click **Get started** và làm theo hướng dẫn
5. **BẮT BUỘC** phải bật 2FA để tạo App Password

### 1.2 Tạo App Password
1. Vẫn trong **Security** → **2-Step Verification**
2. Cuộn xuống tìm **App passwords** (Mật khẩu ứng dụng)
3. Click **App passwords**
4. Chọn **Mail** từ dropdown
5. Click **Generate**
6. **SAO CHÉP** mật khẩu 16 ký tự (ví dụ: `abcd efgh ijkl mnop`)
7. **LƯU Ý**: Mật khẩu này chỉ hiển thị 1 lần!

## 📝 Bước 2: Cập nhật Configuration

Mở file `auth/email_config.php` và thay đổi:

```php
// Thay đổi các dòng này:
define('SMTP_USERNAME', 'your-actual-email@gmail.com'); // Email Gmail thật của bạn
define('SMTP_PASSWORD', 'your-16-digit-app-password'); // App Password từ bước 1.2
define('SMTP_FROM_EMAIL', 'your-actual-email@gmail.com'); // Email Gmail thật của bạn
```

**Ví dụ:**
```php
define('SMTP_USERNAME', 'phuong.vo@gmail.com');
define('SMTP_PASSWORD', 'abcd efgh ijkl mnop');
define('SMTP_FROM_EMAIL', 'phuong.vo@gmail.com');
```

## 🧪 Bước 3: Test Configuration

1. Chạy test script:
   ```
   http://localhost/project--semester2/test_smtp_connection.php
   ```

2. Kiểm tra kết quả:
   - ✅ **SMTP Connection successful**: Kết nối thành công
   - ✅ **Email sending test completed**: Gửi email thành công
   - ❌ **SMTP Connection failed**: Có lỗi kết nối

3. Xem chi tiết trong `auth/email_log.txt`

## 🔧 Troubleshooting

### Lỗi thường gặp:

#### 1. "SMTP Connection failed"
**Nguyên nhân:**
- Firewall/antivirus chặn port 587
- Internet connection
- Sai host/port

**Giải pháp:**
- Tắt tạm thời antivirus
- Kiểm tra internet
- Thử port 465 (SSL)

#### 2. "SMTP Authentication failed"
**Nguyên nhân:**
- Sai App Password
- Chưa bật 2FA
- Sai email

**Giải pháp:**
- Tạo lại App Password
- Đảm bảo 2FA đã bật
- Kiểm tra email chính xác

#### 3. "TLS encryption failed"
**Nguyên nhân:**
- PHP không hỗ trợ TLS
- Firewall chặn TLS

**Giải pháp:**
- Cập nhật PHP
- Thử port 465 với SSL

## 📧 Test với Email Thật

Sau khi cấu hình xong:

1. **Đăng ký tài khoản mới** trên website
2. **Kiểm tra email** (cả inbox và spam)
3. **Click link verification** trong email
4. **Đăng nhập** để test

## 🔒 Bảo mật

- **KHÔNG BAO GIỜ** chia sẻ App Password
- **KHÔNG** commit App Password vào Git
- **THAY ĐỔI** App Password định kỳ
- **SỬ DỤNG** email riêng cho development

## 📱 Alternative: Sử dụng Email Khác

Nếu không muốn dùng Gmail, có thể dùng:

### Outlook/Hotmail:
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
```

### Yahoo:
```php
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
```

### Custom SMTP:
```php
define('SMTP_HOST', 'your-smtp-server.com');
define('SMTP_PORT', 587);
```

## ✅ Checklist

- [ ] Bật 2-Factor Authentication trên Gmail
- [ ] Tạo App Password cho Mail
- [ ] Cập nhật `auth/email_config.php`
- [ ] Test SMTP connection
- [ ] Test đăng ký tài khoản mới
- [ ] Kiểm tra email verification
- [ ] Test đăng nhập sau verification

## 🆘 Hỗ trợ

Nếu vẫn gặp vấn đề:

1. **Kiểm tra log**: `auth/email_log.txt`
2. **Test connection**: `test_smtp_connection.php`
3. **Kiểm tra firewall/antivirus**
4. **Thử email khác** (Outlook, Yahoo)
5. **Liên hệ support** với thông tin lỗi

---

**Lưu ý**: Hệ thống sẽ fallback về logging nếu SMTP fail, nên registration vẫn hoạt động nhưng không gửi email thật.
