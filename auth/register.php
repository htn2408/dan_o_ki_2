<?php
session_start();
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debug: Log POST data
    error_log("Registration attempt: " . print_r($_POST, true));
    
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']); // plaintext theo yêu cầu
    $role     = isset($_POST['role']) && in_array($_POST['role'], ['seeker','employer']) ? $_POST['role'] : 'seeker';
    
    // Debug: Log processed data
    error_log("Processed data - Username: $username, Email: $email, Role: $role");

    if (!$database) {
        $error = "Database connection failed!";
    } else {
        $exists = $database->has('users', [
            'OR' => [
                'username' => $username,
                'email'    => $email
            ]
        ]);
    }

    if ($exists) {
        $error = "Username hoặc email đã tồn tại!";
        error_log("Registration failed: User already exists");
    } else {
        error_log("User data is unique, proceeding with registration");
        // Start transaction
        if (!$database) {
            $error = "Database connection failed!";
        } else {
            $database->pdo->beginTransaction();
        
        try {
            // Create user
            $userData = [
                'username' => $username,
                'email'    => $email,
                'password' => $password,
                'role'     => $role,
                'email_verified' => 1  // Auto-verify for normal registration flow
            ];
            
            // If employer, create company first
            if ($role === 'employer') {
                $companyName = trim($_POST['company_name'] ?? '');
                $companyLocation = trim($_POST['company_location'] ?? '');
                $companyWebsite = trim($_POST['company_website'] ?? '');
                
                if (empty($companyName)) {
                    throw new Exception("Company name is required for employers");
                }
                
                // Create company
                $companyResult = $database->insert('companies', [
                    'name' => $companyName,
                    'location' => $companyLocation ?: 'Not specified',
                    'website' => $companyWebsite ?: null
                ]);
                
                if (!$companyResult) {
                    throw new Exception("Failed to create company");
                }
                
                $companyId = $database->id();
                $userData['company_id'] = $companyId;
            }
            
            // Create user
            $userResult = $database->insert('users', $userData);
            
            if (!$userResult) {
                throw new Exception("Failed to create user");
            }
            
            $userId = $database->id();
            
            // Commit transaction
            $database->pdo->commit();
            
            // Send verification email (optional - for future use)
            require_once __DIR__ . "/email_helpers.php";
            $emailResult = sendVerificationEmail($userId, $email, $username);
            
            error_log("Email result: " . print_r($emailResult, true));
            
            // Auto-login after successful registration
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            
            // Redirect to appropriate page based on role
            if ($role === 'admin') {
                header("Location: ../admin/");
            } elseif ($role === 'employer') {
                header("Location: ../employer/");
            } else {
                header("Location: ../index.php");
            }
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction
            $database->pdo->rollBack();
            $error = "Đăng ký thất bại: " . $e->getMessage();
        }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        html, body {
            margin-bottom: 20px;
            margin: 0;
        }
        
        body {
            background: url('../assets/img/logo/login.jpg') center center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            padding: 40px 0;
            min-height: 100vh;
            overflow-y: auto;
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
        <h2>Register</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group mb-3">
                <label>Username</label>
                <input type="text" name="username" required class="form-control">
            </div>
            <div class="form-group mb-3">
                <label>Email</label>
                <input type="email" name="email" required class="form-control">
            </div>
            <div class="form-group mb-3">
                <label>Password</label>
                <input type="password" name="password" required class="form-control">
            </div>
            <div class="form-group mb-3">
                <label>Role</label>
                <select name="role" class="form-select">
                    <option value="seeker">Job Seeker</option>
                    <option value="employer">Employer</option>
                </select>
            </div>
            <div id="employer-fields" style="display:none;">
              <div class="form-group mb-3">
                <label>Company Name <span style="color:red;">*</span></label>
                <input type="text" name="company_name" class="form-control" placeholder="Your company name" required>
              </div>
              <div class="form-group mb-3">
                <label>Company Location</label>
                <input type="text" name="company_location" class="form-control" placeholder="City, Country">
              </div>
              <div class="form-group mb-3">
                <label>Company Website</label>
                <input type="url" name="company_website" class="form-control" placeholder="https://example.com">
              </div>
            </div>
            <button type="submit" class="btn btn-success w-100 rounded">Register</button>
            <p class="text-center mt-3">
                Already have an account?
                <a href="login.php" style="color:blue; margin-left:5px;">Login</a>
            </p>
        </form>
    </div>
    <script>
        (function(){
            var roleSel = document.querySelector('select[name="role"]');
            var empBox = document.getElementById('employer-fields');
            function toggle(){ empBox.style.display = roleSel && roleSel.value === 'employer' ? '' : 'none'; }
            if (roleSel && empBox) {
            roleSel.addEventListener('change', toggle);
            toggle();
            }
        })();
    </script>
</body>
</html>
