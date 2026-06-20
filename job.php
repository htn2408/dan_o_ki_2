<?php
session_start();
require_once __DIR__ . "/auth/db.php";
// Align with index.php header nav logic
$username = $_SESSION['username'] ?? null;

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo "Invalid job id";
    exit;
}

$job = $database->get('jobs', [
    '[>]companies' => ['company_id' => 'id'],
    '[>]categories' => ['category_id' => 'id']
], [
    'jobs.id', 'jobs.title', 'jobs.description', 'jobs.location', 'jobs.salary_min', 'jobs.salary_max',
    'jobs.experience_level', 'jobs.job_type', 'jobs.is_remote', 'jobs.skills', 'jobs.perks', 'jobs.deadline', 'jobs.created_at',
    'companies.name(company_name)', 'companies.location(company_location)', 'companies.website(company_website)',
    'categories.name(category_name)'
], [
    'jobs.id' => $id
]);

if (!$job) {
    http_response_code(404);
    echo "Job not found";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title><?php echo htmlspecialchars($job['title']); ?> - Job Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body {
        background: #f8f9fa;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 0;
      }
      
      /* Navigation Bar */
      .navbar {
        background: white;
        border-bottom: 1px solid #e9ecef;
        padding: 15px 0;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      
      .nav-brand {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #333;
      }
      
      .nav-logo {
        width: 40px;
        height: 40px;
        background: #007bff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        color: white;
        font-weight: bold;
        font-size: 18px;
      }
      
      .nav-brand-text {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 0;
      }
      
      .nav-brand-subtitle {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: -5px;
      }
      
      .nav-links {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 30px;
      }
      
      .nav-links a {
        color: #333;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: color 0.2s ease;
      }
      
      .nav-links a:hover {
        color: #007bff;
        text-decoration: none;
      }
      
      .nav-user {
        display: flex;
        align-items: center;
        gap: 15px;
      }
      
      .nav-greeting {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0;
      }
      
      .btn-logout {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
      }
      
      .btn-logout:hover {
        background: #c82333;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
      }
      
      .main-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
        margin-bottom: 100px;
      }
      
      .back-button {
        background: #dc3545;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 30px;
        transition: all 0.2s ease;
      }
      
      .back-button:hover {
        background: #c82333;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
      }
      
      .job-header {
        background: white;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      
      .job-title {
        color: #333;
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 15px;
        line-height: 1.2;
      }
      
      .job-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
      }
      
      .job-meta-item {
        background: #f8f9fa;
        color: #495057;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1px solid #e9ecef;
      }
      
      .job-meta-item.remote {
        background: #d1ecf1;
        color: #0c5460;
        border-color: #bee5eb;
      }
      
      .salary-highlight {
        background: #28a745;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 20px;
      }
      
      .job-details {
        background: white;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      
      .section-title {
        color: #333;
        font-weight: 600;
        font-size: 1.4rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
      }
      
      .job-description {
        color: #495057;
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 25px;
      }
      
      .skills-perks {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
      }
      
      .skills-perks-item {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #007bff;
      }
      
      .skills-perks-item h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 1rem;
      }
      
      .skills-perks-item p {
        color: #495057;
        margin: 0;
        font-size: 0.95rem;
      }
      
      .company-info {
        background: white;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      
      .company-name {
        color: #333;
        font-weight: 600;
        font-size: 1.3rem;
        margin-bottom: 10px;
      }
      
      .company-location {
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 15px;
      }
      
      .company-website {
        background: #007bff;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        display: inline-block;
        transition: all 0.2s ease;
      }
      
      .company-website:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
      }
      
      .apply-section {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      
      .form-control {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 12px 15px;
        font-size: 0.95rem;
        background: white;
        transition: border-color 0.2s ease;
      }
      
      .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
      }
      
      .btn-apply {
        background: #28a745;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
      }
      
      .btn-apply:hover {
        background: #218838;
        transform: translateY(-1px);
      }
      
      @media (max-width: 768px) {
        .nav-container {
          flex-direction: column;
          gap: 15px;
        }
        
        .nav-links {
          gap: 20px;
        }
        
        .nav-user {
          flex-direction: column;
          gap: 10px;
        }
        
        .job-title {
          font-size: 1.8rem;
        }
        
        .job-meta {
          gap: 10px;
        }
        
        .skills-perks {
          grid-template-columns: 1fr;
        }
      }
      .toast-message {
        position: fixed;
        top: 80px;
        right: 20px;
        min-width: 250px;
        background-color: #333;
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 16px;
        z-index: 9999;
        font-size: 17px;
        opacity: 0;
        transform: translateY(20px); /* ban đầu hơi trượt xuống */
        transition: opacity 0.5s ease, transform 0.5s ease;
      }

      /* Khi hiển thị */
      .toast-message.show {
        opacity: 1;
        transform: translateY(0); /* trở về vị trí gốc */
      }

      /* Khi ẩn đi */
      .toast-message.hide {
        opacity: 0;
        transform: translateY(-20px); /* trượt lên trên */
      }

      .toast-success { 
        background-color: #3fa728ff; 
      }
      .toast-error { 
        background-color: #f21e33ff; 
      }
    </style>
  </head>
  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="main-container">
      <!-- Back Button -->
      <a href="jobs.php" class="back-button">
        <i class="fas fa-arrow-left"></i>Back to Jobs
      </a>

      <!-- Job Header -->
      <div class="job-header">
        <h1 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h1>
        
        <div class="job-meta">
          <span class="job-meta-item"><?php echo htmlspecialchars($job['company_name']); ?></span>
          <span class="job-meta-item"><?php echo htmlspecialchars($job['location']); ?></span>
          <span class="job-meta-item"><?php echo ucfirst($job['job_type']); ?></span>
          <span class="job-meta-item"><?php echo ucfirst($job['experience_level']); ?></span>
          <span class="job-meta-item"><?php echo htmlspecialchars($job['category_name']); ?></span>
          <?php if ($job['is_remote']): ?>
            <span class="job-meta-item remote">Remote</span>
          <?php endif; ?>
        </div>
        
        <?php if ($job['salary_min'] || $job['salary_max']): ?>
          <div class="salary-highlight">
            <i class="fas fa-dollar-sign"></i> 
            $<?php echo (int)$job['salary_min']; ?> - $<?php echo (int)$job['salary_max']; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Job Details -->
      <div class="job-details">
        <h2 class="section-title">Job Description</h2>
        <div class="job-description">
          <?php echo nl2br(htmlspecialchars($job['description'])); ?>
        </div>
        
        <?php if (!empty($job['skills']) || !empty($job['perks'])): ?>
          <div class="skills-perks">
            <?php if (!empty($job['skills'])): ?>
              <div class="skills-perks-item">
                <h5><i class="fas fa-tools"></i> Required Skills</h5>
                <p><?php echo htmlspecialchars($job['skills']); ?></p>
              </div>
            <?php endif; ?>
            
            <?php if (!empty($job['perks'])): ?>
              <div class="skills-perks-item">
                <h5><i class="fas fa-gift"></i> Benefits & Perks</h5>
                <p><?php echo htmlspecialchars($job['perks']); ?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        
        <?php if (!empty($job['deadline'])): ?>
          <div class="skills-perks-item">
            <h5><i class="fas fa-calendar-alt"></i> Application Deadline</h5>
            <p><?php echo htmlspecialchars($job['deadline']); ?></p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Company Information -->
      <div class="company-info">
        <h2 class="section-title">About Company</h2>
        <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
        <?php if (!empty($job['company_location'])): ?>
          <div class="company-location">
            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['company_location']); ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($job['company_website'])): ?>
          <a href="<?php echo htmlspecialchars($job['company_website']); ?>" target="_blank" rel="noopener" class="company-website">
            <i class="fas fa-external-link-alt"></i> Visit Company Website
          </a>
        <?php endif; ?>
      </div>

      <div class="apply-section">
        <h2 class="section-title">Apply for this Position</h2>
        <?php if (!$username): ?>
          <div class="alert alert-warning">Please <a href="auth/login.php">sign in</a> to apply!</div>
        <?php else: ?>
        <form id="apply-form" enctype="multipart/form-data">
          <input type="hidden" name="job_id" value="<?php echo (int)$id; ?>">
          <div class="row g-3">
            <div class="col-md-6 mb-3">
              <input class="form-control" name="full_name" placeholder="Your Full Name" required>
            </div>
            <div class="col-md-6 mb-3">
              <input class="form-control" name="email" type="email" placeholder="Email Address" required>
            </div>
            <div class="col-md-6 mb-3">
              <input class="form-control" name="phone" type="tel" placeholder="Phone Number (10 digits starting with 0)" 
                     pattern="^0[0-9]{9}$" 
                     title="Please enter a valid 10-digit phone number starting with 0"
                     maxlength="10">
            </div>
            <div class="col-md-6 mb-3">
              <input id="cv" class="form-control-file" name="cv" type="file" accept=".pdf,.doc,.docx" required>
              <small class="text-muted">Upload your resume (PDF, DOC, DOCX)</small>
            </div>
            <div class="col-12">
              <textarea class="form-control" name="cover_letter" placeholder="Cover Letter (Optional)" rows="5"></textarea>
            </div>
            <div class="col-12 d-flex justify-content-center">
              <button type="submit" class="btn-apply" style="margin-top:30px;">
                <i class="fas fa-paper-plane"></i> Submit Application
              </button>
            </div>
          </div>
          </div>
        </form>
        <?php endif; ?>
      </div> 
        <?php include __DIR__ . '/partials/footer.php'; ?>
    <script>
      document.getElementById('cv').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'No file chosen';
      });
    </script>

    <!-- JS for header/menu (match index.php) -->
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
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    <script>
      function showToast(message, type = 'success') {
        const toast = document.getElementById("toast");
        toast.textContent = message;
        toast.className = `toast-message toast-${type} show`;

        setTimeout(() => {
          toast.classList.add("hide"); // bắt đầu ẩn
        }, 2500);

        setTimeout(() => {
          toast.className = "toast-message"; // reset
        }, 3500);
      }

      // Phone number validation
      const phoneInput = document.querySelector('input[name="phone"]');
      if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
          // Remove any non-digit characters
          let value = e.target.value.replace(/\D/g, '');
          
          // Limit to 10 digits
          if (value.length > 10) {
            value = value.substring(0, 10);
          }
          
          e.target.value = value;
          
          // Validate phone number format
          const phoneRegex = /^0[0-9]{9}$/;
          if (value.length === 10 && !phoneRegex.test(value)) {
            e.target.setCustomValidity('Phone number must start with 0 and have exactly 10 digits');
          } else if (value.length > 0 && value.length < 10) {
            e.target.setCustomValidity('Phone number must have exactly 10 digits');
          } else {
            e.target.setCustomValidity('');
          }
        });
      }

      const form = document.getElementById('apply-form');
      if (form) {
        form.addEventListener('submit', async (e) => {
          e.preventDefault();
          
          // Validate phone number before submission
          const phoneValue = phoneInput.value;
          const phoneRegex = /^0[0-9]{9}$/;
          if (phoneValue && !phoneRegex.test(phoneValue)) {
            showToast('Please enter a valid 10-digit phone number starting with 0', 'error');
            return;
          }
          
          try {
            const res = await fetch('auth/apply.php', { method: 'POST', body: new FormData(form) });
            const data = await res.json();
            if (data.ok) {
              showToast('Apply Successfully!', 'success');
              form.reset();
            } else {
              showToast(data.error || 'Error!', 'error');
            }
          } catch (err) {
            showToast('Network error', 'error');
          }
        });
      }
      </script>
      <div id="toast" class="toast-message"></div>
  </body>
 </html>


