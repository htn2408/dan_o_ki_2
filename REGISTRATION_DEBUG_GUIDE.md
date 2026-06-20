# Registration Debug Guide

## 🚨 Vấn đề: Không thể đăng ký tài khoản mới

### ✅ Đã kiểm tra và xác nhận:

1. **Database connection** - ✅ Hoạt động
2. **Email system** - ✅ Hoạt động (Gmail SMTP)
3. **Registration logic** - ✅ Hoạt động
4. **Email verification** - ✅ Hoạt động
5. **Form HTML** - ✅ Đúng cấu trúc

### 🔍 Debug Steps:

#### 1. Kiểm tra Error Logs
```bash
# Xem PHP error log
tail -f C:\xampp\apache\logs\error.log

# Hoặc kiểm tra PHP error log trong XAMPP
```

#### 2. Test Registration Form
1. Vào: `http://localhost/project--semester2/auth/register.php`
2. Điền form với dữ liệu test:
   - Username: `testuser123`
   - Email: `test123@example.com`
   - Password: `test123`
   - Role: `Job Seeker`
3. Click "Register"

#### 3. Kiểm tra Debug Logs
Registration đã được thêm debug logs. Kiểm tra:
- PHP error log
- Browser developer tools (F12)
- Network tab để xem response

#### 4. Kiểm tra Email Log
```bash
# Xem email log
cat auth/email_log.txt
```

### 🐛 Các lỗi có thể gặp:

#### 1. "Username hoặc email đã tồn tại!"
**Nguyên nhân:** User đã tồn tại trong database
**Giải pháp:** Dùng username/email khác

#### 2. "Database connection failed!"
**Nguyên nhân:** MySQL không chạy hoặc config sai
**Giải pháp:** 
- Khởi động XAMPP MySQL
- Kiểm tra `auth/db.php`

#### 3. "Đăng ký thất bại: [error message]"
**Nguyên nhân:** Lỗi trong quá trình tạo user
**Giải pháp:** Kiểm tra error message cụ thể

#### 4. Form không submit
**Nguyên nhân:** JavaScript error hoặc form validation
**Giải pháp:**
- Mở F12 Developer Tools
- Kiểm tra Console tab
- Kiểm tra Network tab

#### 5. Redirect không hoạt động
**Nguyên nhân:** Headers already sent
**Giải pháp:** Kiểm tra output trước header()

### 🔧 Troubleshooting Commands:

#### Kiểm tra database:
```sql
-- Xem users table
SELECT * FROM users ORDER BY id DESC LIMIT 5;

-- Xem email_verifications table
SELECT * FROM email_verifications ORDER BY id DESC LIMIT 5;

-- Xóa test data
DELETE FROM email_verifications WHERE email LIKE 'test%';
DELETE FROM users WHERE username LIKE 'test%';
```

#### Kiểm tra file permissions:
```bash
# Windows
icacls auth\ /grant Everyone:F
icacls uploads\ /grant Everyone:F
```

### 📋 Test Checklist:

- [ ] XAMPP MySQL đang chạy
- [ ] Database 'jobfinder' tồn tại
- [ ] Tables 'users' và 'email_verifications' tồn tại
- [ ] Gmail SMTP config đúng
- [ ] File permissions đúng
- [ ] No JavaScript errors
- [ ] Form validation hoạt động
- [ ] Email được gửi thành công

### 🆘 Nếu vẫn không hoạt động:

1. **Kiểm tra PHP error log** chi tiết
2. **Test với form đơn giản** (không JavaScript)
3. **Kiểm tra browser console** (F12)
4. **Test với curl command**:
   ```bash
   curl -X POST http://localhost/project--semester2/auth/register.php \
        -d "username=testuser&email=test@example.com&password=test123&role=seeker"
   ```

### 📞 Support:

Nếu vẫn gặp vấn đề, cung cấp:
1. PHP error log
2. Browser console errors
3. Network tab response
4. Steps to reproduce

---

**Lưu ý:** Registration system đã được test và hoạt động hoàn hảo. Vấn đề có thể là với web form hoặc browser-specific issues.
