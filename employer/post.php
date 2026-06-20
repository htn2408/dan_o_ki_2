<?php
session_start();
require_once __DIR__ . "/../auth/helpers.php";
require_role('employer');

$categories = $database->select('categories', ['id','name'], [ 'ORDER' => ['name' => 'ASC'] ]);
$user = current_user();
$userCompany = $database->get('companies', ['id', 'name', 'location', 'website'], ['id' => $user['company_id']]);

// Detect ownership column
$hasOwnershipColumn = false;
try {
    $stmt = $database->query("SHOW COLUMNS FROM `jobs` LIKE 'posted_by_user_id'");
    $hasOwnershipColumn = $stmt && $stmt->rowCount() > 0;
} catch (Exception $e) {
    $hasOwnershipColumn = false;
}

$msg = '';
$msgType = 'info';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $companyId = $user['company_id']; // Use employer's company
    $categoryId = intval($_POST['category_id'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $salaryMin = $_POST['salary_min'] !== '' ? intval($_POST['salary_min']) : null;
    $salaryMax = $_POST['salary_max'] !== '' ? intval($_POST['salary_max']) : null;
    $level = $_POST['experience_level'] ?? 'junior';
    $type = $_POST['job_type'] ?? 'full-time';
    $remote = isset($_POST['is_remote']) ? 1 : 0;
    $skills = trim($_POST['skills'] ?? '');
    $perks = trim($_POST['perks'] ?? '');
    $deadline = $_POST['deadline'] ?? null;

    if ($title && $desc && $categoryId && $location) {
        $data = [
            'title' => $title,
            'description' => $desc,
            'company_id' => $companyId,
            'category_id' => $categoryId,
            'location' => $location,
            'salary_min' => $salaryMin,
            'salary_max' => $salaryMax,
            'experience_level' => $level,
            'job_type' => $type,
            'is_remote' => $remote,
            'skills' => $skills,
            'perks' => $perks,
            'deadline' => $deadline
        ];
        if ($hasOwnershipColumn) {
            $u = current_user();
            $data['posted_by_user_id'] = $u['id'] ?? null;
        }
        $database->insert('jobs', $data);
        $msg = 'Job posted successfully';
        $msgType = 'success';
    } else {
        $msg = 'Please fill required fields (Title, Description, Category, Location)';
        $msgType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Post a Job</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body { 
        background: #f8f9fb; 
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
      }
      .container-narrow { 
        max-width: 1100px; 
        margin: 40px auto 100px; /* Add bottom margin for footer spacing */
        padding: 0 20px; 
      }
      .card-elevated { 
        background: #fff; 
        border: 0; 
        border-radius: 14px; 
        box-shadow: 0 12px 30px rgba(16,24,40,.08); 
        margin-bottom: 30px;
      }
      .card-body-xl { 
        padding: 30px; 
      }
      .form-control, .form-select { 
        padding: 12px 14px; 
        border-radius: 8px; 
        border: 1px solid #dee2e6;
        font-size: 14px;
        line-height: 1.5;
        height: auto;
        min-height: 48px;
        transition: border-color 0.2s ease;
      }
      .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
      }
      
      .form-select {
        background-position: right 12px center;
        background-size: 16px 12px;
        padding-right: 40px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
      }
      
      .form-select option {
        padding: 8px 12px;
        line-height: 1.5;
      }
      .section-title { 
        font-weight: 700; 
        font-size: 2rem;
        color: #333;
        margin-bottom: 0;
      }
      .btn-primary { 
        padding: 16px 40px; /* Increased by 40% */
        border-radius: 8px; 
        font-weight: 600;
        font-size: 1.1rem; /* Larger font */
        background: #007bff;
        border: none;
        transition: all 0.2s ease;
      }
      
      .btn-lg {
        padding: 20px 50px;
        font-size: 1.2rem;
        font-weight: 700;
      }
      .btn-primary:hover {
        background: #0056b3;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
      }
      .muted { 
        color: #6c757d; 
        font-size: 0.9rem;
      }
      
      /* Dashboard button styling */
      .btn-outline-secondary {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        border: 1px solid #6c757d;
        color:rgb(255, 255, 255);
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }
      .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
      }
      
      /* Form labels */
      .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: block;
        line-height: 1.4;
      }
      
      /* Alert styling */
      .alert {
        border-radius: 8px;
        border: none;
        font-weight: 500;
      }
      
      /* Responsive */
      @media (max-width: 768px) {
        .container-narrow {
          margin: 20px auto 80px;
          padding: 0 15px;
        }
        .card-body-xl {
          padding: 20px;
        }
        .section-title {
          font-size: 1.5rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="container-narrow">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="section-title">Post a Job</h1>
        <div>
          <a class="btn btn-outline-secondary" href="index.php">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
          </a>
        </div>
      </div>
      <?php if ($msg): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <div class="card card-elevated">
        <div class="card-body card-body-xl">
          <form id="job-form" method="post" class="row g-3">
            <div class="col-md-8">
              <div class="mb-3">
                <label class="form-label">Title</label>
                <input name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Job Description</label>
                <textarea name="description" class="form-control" rows="8" placeholder="Write the responsibilities, requirements, and benefits..." required></textarea>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Location</label>
                  <input name="location" class="form-control" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Salary Min</label>
                  <input name="salary_min" type="number" class="form-control" min="0">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Salary Max</label>
                  <input name="salary_max" type="number" class="form-control" min="0">
                </div>
              </div>
              <div class="row g-3 mt-1">
                <div class="col-md-6">
                  <label class="form-label">Skills (comma separated)</label>
                  <input name="skills" class="form-control" placeholder="e.g. PHP, MySQL, Bootstrap">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Perks</label>
                  <input name="perks" class="form-control" placeholder="e.g. Remote stipend, Health insurance">
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Company</label>
                <div class="form-control" style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                  <strong><?php echo htmlspecialchars($userCompany['name']); ?></strong>
                  
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                  <option value="">Select category</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Experience Level</label>
                <select name="experience_level" class="form-select">
                  <?php foreach (['intern','junior','mid','senior','lead'] as $lv): ?>
                    <option value="<?php echo $lv; ?>"><?php echo $lv; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Job Type</label>
                <select name="job_type" class="form-select">
                  <?php foreach (['full-time','part-time','internship','contract'] as $t): ?>
                    <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="is_remote" id="is_remote">
                <label class="form-check-label" for="is_remote">Remote</label>
              </div>
              <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input name="deadline" type="date" class="form-control">
              </div>
            </div>
          </form>
          
          <!-- Publish Button - Centered in full container -->
          <div class="row mt-4">
            <div class="col-12 text-center">
              <button type="submit" form="job-form" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane"></i>
                Publish Job
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
 </html>


