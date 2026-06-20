<?php
session_start();
require_once __DIR__ . '/auth/helpers.php';
require_login();

// Force refresh user data from session
$user = current_user();
$flash = '';
$errors = [];

// Debug: Check if user data is correct
if ($user && isset($_SESSION['username'])) {
    // Ensure we're showing the correct user
    if ($user['username'] !== $_SESSION['username']) {
        // Force refresh from database
        $user = $database->get('users', ['id','username','email','role'], ['username' => $_SESSION['username']]);
    }
}

// Additional debug: Log session info (remove in production)
if (isset($_GET['debug']) && $_GET['debug'] === '1') {
    echo "<pre>Session Data:\n";
    print_r($_SESSION);
    echo "\nCurrent User:\n";
    print_r($user);
    echo "</pre>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email!'; }
        if (!$errors) {
            $database->update('users', ['email' => $email], ['id' => $user['id']]);
            $flash = 'Update profile successfully!';
            $user = current_user();
        }
    } elseif ($action === 'password') {
        $pass = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        if (strlen($pass) < 6) { $errors[] = 'Password must be at least 6 characters long!'; }
        if ($pass !== $confirm) { $errors[] = 'Confirm password does not match!'; }
        if (!$errors) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $database->update('users', ['password' => $hash], ['id' => $user['id']]);
            $flash = 'Change password successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="utf-8" />
    <title>My Account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="manifest" href="site.webmanifest" />
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css" />
    <link rel="stylesheet" href="assets/css/price_rangs.css" />
    <link rel="stylesheet" href="assets/css/slicknav.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="assets/css/themify-icons.css" />
    <link rel="stylesheet" href="assets/css/slick.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body { background: #f8f9fb; }
      
      .main-container {
        background: #fff;
        margin: 40px auto 40px; /* header spacing */
        padding: 40px;
        max-width: 1000px;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(16,24,40,.08);
        border: 0;
      }
      
      .page-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 3px solid #fb246a;
      }
      
      .page-title { 
        font-weight: 700; 
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #fb246a, #e91e63);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }
      
      .page-subtitle {
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 0;
      }
      
      .card-elevated { 
        background: #fff; 
        border: 0; 
        border-radius: 20px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-top: 4px solid #fb246a;
        overflow: hidden;
      }
      
      .card-elevated:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
      }
      
      .card-body-xl { 
        padding: 35px; 
      }
      
      .card-title {
        font-weight: 600;
        font-size: 1.3rem;
        color: #333;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
      }
      
      .card-title i {
        color: #fb246a;
        font-size: 1.5rem;
      }
      
      .form-label { 
        font-weight: 600; 
        color: #333; 
        margin-bottom: 8px;
        font-size: 0.95rem;
      }
      
      .form-control { 
        padding: 15px 20px; 
        border-radius: 12px; 
        border: 2px solid #e9ecef;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
      }
      
      .form-control:focus { 
        border-color: #fb246a; 
        box-shadow: 0 0 0 3px rgba(251, 36, 106, 0.1);
        background: #fff;
        outline: none;
      }
      
      .form-control:disabled {
        background: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
      }
      
      .btn-primary { 
        background: linear-gradient(135deg, #fb246a, #e91e63);
        border: none;
        padding: 15px 30px; 
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(251, 36, 106, 0.3);
        width: 100%;
      }
      
      .btn-primary:hover {
        background: linear-gradient(135deg, #e91e63, #c2185b);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(251, 36, 106, 0.4);
      }
      
      .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
        font-weight: 500;
      }
      
      .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #155724;
        border-left: 4px solid #28a745;
      }
      
      .alert-danger {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        color: #721c24;
        border-left: 4px solid #dc3545;
      }
      
      .user-info-card {
        background: #ffffff;
        color: #333;
        border-radius: 14px;
        padding: 30px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 12px 30px rgba(16,24,40,.08);
        border: 1px solid #eef2f7;
      }
      
      .user-avatar {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2rem;
        border: 3px solid rgba(255, 255, 255, 0.3);
      }
      
      .user-name {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 5px;
      }
      
      .user-role {
        font-size: 1rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
      }
      
      .stats-row {
        display: flex;
        justify-content: space-around;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
      }
      
      .stat-item {
        text-align: center;
      }
      
      .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        display: block;
      }
      
      .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
      }
      
      /* Responsive */
      @media (max-width: 768px) {
        .main-container {
          margin: 100px 20px 20px;
          padding: 25px;
        }
        
        .page-title {
          font-size: 2rem;
        }
        
        .card-body-xl {
          padding: 25px;
        }
        
        .stats-row {
          flex-direction: column;
          gap: 15px;
        }
      }
    </style>
  </head>
  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="main-container">
      <div class="page-header">
        <h1 class="page-title"><i class="fas fa-user-circle"></i> Your Account</h1>
        <p class="page-subtitle">Manage personal information and account settings</p>
      </div>
      
      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <i class="fas fa-exclamation-triangle"></i>
          <?php echo htmlspecialchars(implode('<br>', $errors)); ?>
        </div>
      <?php endif; ?>
      <?php if ($flash): ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i>
          <?php echo htmlspecialchars($flash); ?>
        </div>
      <?php endif; ?>

      <!-- User Info Card -->
      <div class="user-info-card">
        <div class="user-avatar">
          <i class="fas fa-user"></i>
        </div>
        <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
        <div class="user-role"><?php echo ucfirst($user['role']); ?></div>
        <div class="stats-row">
          <div class="stat-item">
            <span class="stat-number"><?php echo date('Y'); ?></span>
            <span class="stat-label">Member from</span>
          </div>
          <div class="stat-item">
            <span class="stat-number"><?php echo strlen($user['email']); ?></span>
            <span class="stat-label">Email length</span>
          </div>
          <div class="stat-item">
            <span class="stat-number"><?php echo $user['role'] === 'seeker' ? 'Job Seeker' : ($user['role'] === 'employer' ? 'Employer' : 'Admin'); ?></span>
            <span class="stat-label">Role</span>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card card-elevated">
            <div class="card-body card-body-xl">
              <h5 class="card-title">
                <i class="fas fa-id-card"></i>
                Personal Information
              </h5>
              <form method="post">
                <input type="hidden" name="action" value="profile">
                <div class="mb-4">
                  <label class="form-label">
                    <i class="fas fa-user"></i>
                    Name
                  </label>
                  <input class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                  <small class="form-text text-muted">Login name cannot be changed</small>
                </div>
                <div class="mb-4">
                  <label class="form-label">
                    <i class="fas fa-envelope"></i>
                    Email
                  </label>
                  <input name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Enter your email">
                </div>
                <button class="btn btn-primary">
                  <i class="fas fa-save"></i>
                  Save changes
                </button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card card-elevated">
            <div class="card-body card-body-xl">
              <h5 class="card-title">
                <i class="fas fa-lock"></i>
                Change password
              </h5>
              <form method="post">
                <input type="hidden" name="action" value="password">
                <div class="mb-4">
                  <label class="form-label">
                    <i class="fas fa-key"></i>
                    New password
                  </label>
                  <input name="password" type="password" class="form-control" required placeholder="Enter new password">
                  <small class="form-text text-muted">Minimum 6 characters</small>
                </div>
                <div class="mb-4">
                  <label class="form-label">
                    <i class="fas fa-key"></i>
                    Confirm
                  </label>
                  <input name="confirm" type="password" class="form-control" required placeholder="Re-enter new password">
                </div>
                <button class="btn btn-primary">
                  <i class="fas fa-shield-alt"></i>
                  Change password
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <script src="./assets/js/jquery.slicknav.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/price_rangs.js"></script>
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
  </body>
 </html>
