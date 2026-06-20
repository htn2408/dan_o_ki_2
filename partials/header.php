<?php
// Always get username from session to ensure current user
$username = $_SESSION['username'] ?? null;
$isEmployer = false; $isSeeker = false;

// Detect if we're in a subdirectory (employer/, seeker/, admin/)
$isSubDirectory = (strpos($_SERVER['REQUEST_URI'], '/employer/') !== false || 
                   strpos($_SERVER['REQUEST_URI'], '/seeker/') !== false || 
                   strpos($_SERVER['REQUEST_URI'], '/admin/') !== false ||
                   strpos($_SERVER['SCRIPT_NAME'], '/employer/') !== false ||
                   strpos($_SERVER['SCRIPT_NAME'], '/seeker/') !== false ||
                   strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
try {
  if ($username) {
    if (!isset($database)) { require_once __DIR__ . '/../auth/db.php'; }
    if (isset($database)) {
      $u = $database->get('users', ['role'], ['username' => $username]);
      if ($u && isset($u['role'])) {
        $isEmployer = $u['role'] === 'employer';
        $isSeeker = $u['role'] === 'seeker';
      }
    }
  }
} catch (Throwable $e) { $isEmployer = false; $isSeeker = false; }
?>
<!-- User Dropdown Styles -->
<style>
    .header-area{
      background-color: #f8f9fa ;
    }

    .user-dropdown {
        position: relative;
        display: inline-block;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }

    .user-info:hover {
        background: #e9ecef;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }

    .user-name {
        color: #333;
        font-size: 14px;
    }

    .dropdown-arrow {
        font-size: 12px;
        color: #6c757d;
        transition: transform 0.3s ease;
    }

    .user-dropdown.active .dropdown-arrow {
        transform: rotate(180deg);
    }

    .user-dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        border: 1px solid #e9ecef;
        min-width: 280px;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        margin-top: 8px;
    }

    .user-dropdown.active .user-dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-header {
        padding: 20px;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 12px 12px 0 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar-large {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .user-details {
        flex: 1;
    }

    .user-name-large {
        font-weight: 600;
        color: #333;
        font-size: 16px;
        margin-bottom: 2px;
    }

    .user-role {
        color: #6c757d;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dropdown-divider {
        height: 1px;
        background: #e9ecef;
        margin: 0;
    }

    .dropdown-items {
        padding: 8px 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 14px;
    }

    .dropdown-item:hover {
        background: #f8f9fa;
        color: #007bff;
        text-decoration: none;
    }

    .dropdown-item i {
        width: 16px;
        text-align: center;
        color: #6c757d;
    }

    .dropdown-item:hover i {
        color: #007bff;
    }

    .logout-item {
        color: #dc3545;
    }

    .logout-item:hover {
        background: #f8d7da;
        color: #721c24;
    }

    .logout-item i {
        color: #dc3545;
    }

    .logout-item:hover i {
        color: #721c24;
    }

    /* Mobile responsive */
    @media (max-width: 991px) {
        .user-dropdown-menu {
            right: -20px;
            min-width: 250px;
        }
    }

    @media (max-width: 576px) {
        .user-info {
            padding: 6px 10px;
        }
        
        .user-name {
            display: none;
        }
        
        .user-dropdown-menu {
            right: -50px;
            min-width: 220px;
        }
    }
</style>

<header>
      <!-- Header Start -->
      <div class="header-area header-transparrent">
        <div class="headder-top header-sticky">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-lg-3 col-md-2">
                <!-- Logo -->
                <div class="logo">
                  <a href="<?php echo $isSubDirectory ? '../index.php' : 'index.php'; ?>">
                    <img src="<?php echo $isSubDirectory ? '../assets/img/logo/logo.png' : 'assets/img/logo/logo.png'; ?>"  id="preloader-img"/>
                  </a>
                </div>
              </div>
              <div class="col-lg-9 col-md-9">
                <div class="menu-wrapper">
                  <!-- Main-menu -->
                  <div class="main-menu">
                    <nav class="d-none d-lg-block">
                      <ul id="navigation">
                        <li><a href="<?php echo $isSubDirectory ? '../index.php' : 'index.php'; ?>">Home</a></li>
                        <li><a href="<?php echo $isSubDirectory ? '../jobs.php' : 'jobs.php'; ?>">Find Jobs</a></li>
                        <li><a href="<?php echo $isSubDirectory ? '../feedback.php' : 'feedback.php'; ?>">Feedback</a></li>
                        <li><a href="<?php echo $isSubDirectory ? '../contact.php' : 'contact.php'; ?>">Contact</a></li>
                      </ul>
                    </nav>
                  </div>
                  <!-- Header-btn -->
                  <div class="header-btn d-none f-right d-lg-block">
                    <?php if (!$username): ?>
                      <a href="<?php echo $isSubDirectory ? '../auth/register.php' : 'auth/register.php'; ?>" class="btn head-btn1">Register</a>
                      <a href="<?php echo $isSubDirectory ? '../auth/login.php' : 'auth/login.php'; ?>" class="btn head-btn2">Login</a>
                    <?php else: ?>
                      <!-- User Dropdown -->
                      <div class="user-dropdown">
                        <div class="user-info" onclick="toggleUserDropdown()">
                          <div class="user-avatar">
                            <i class="fas fa-user"></i>
                          </div>
                          <span class="user-name"><?php echo htmlspecialchars($username); ?></span>
                          <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <div class="user-dropdown-menu" id="userDropdownMenu">
                          <div class="dropdown-header">
                            <div class="user-avatar-large">
                              <i class="fas fa-user"></i>
                            </div>
                            <div class="user-details">
                              <div class="user-name-large"><?php echo htmlspecialchars($username); ?></div>
                              <div class="user-role"><?php echo ucfirst($isSeeker ? 'Job Seeker' : ($isEmployer ? 'Employer' : 'User')); ?></div>
                            </div>
                          </div>
                          <div class="dropdown-divider"></div>
                          <div class="dropdown-items">
                            <a href="<?php echo $isSubDirectory ? '../account.php' : 'account.php'; ?>" class="dropdown-item">
                              <i class="fas fa-user-cog"></i>
                              <span>Account Settings</span>
                            </a>
                            <?php if ($isSeeker): ?>
                              <a href="<?php echo $isSubDirectory ? '../seeker/applications.php' : 'seeker/applications.php'; ?>" class="dropdown-item">
                                <i class="fas fa-file-alt"></i>
                                <span>My Applications</span>
                              </a>
                              <a href="<?php echo $isSubDirectory ? '../saved_jobs.php' : 'saved_jobs.php'; ?>" class="dropdown-item">
                                <i class="fas fa-bookmark"></i>
                                <span>Saved Jobs</span>
                              </a>
                            <?php endif; ?>
                            <?php if ($isEmployer): ?>
                              <a href="<?php echo $isSubDirectory ? '../employer/index.php' : 'employer/index.php'; ?>" class="dropdown-item">
                                <i class="fas fa-briefcase"></i>
                                <span>Employer Dashboard</span>
                              </a>
                              <a href="<?php echo $isSubDirectory ? '../employer/applicants.php' : 'employer/applicants.php'; ?>" class="dropdown-item">
                                <i class="fas fa-users"></i>
                                <span>Applicants</span>
                              </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a href="<?php echo $isSubDirectory ? '../auth/logout.php' : 'auth/logout.php'; ?>" class="dropdown-item logout-item">
                              <i class="fas fa-sign-out-alt"></i>
                              <span>Logout</span>
                            </a>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <!-- Mobile Menu -->
              <div class="col-12">
                <div class="mobile_menu d-block d-lg-none"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Header End -->
</header>

<!-- User Dropdown JavaScript -->
    <script>
    function toggleUserDropdown() {
        const dropdown = document.querySelector('.user-dropdown');
        dropdown.classList.toggle('active');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.user-dropdown');
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('active');
        }
    });

    // Close dropdown on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelector('.user-dropdown').classList.remove('active');
        }
    });
    </script>