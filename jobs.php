<?php
  session_start();
  require_once __DIR__ . "/auth/db.php";
  require_once __DIR__ . "/auth/helpers.php";

  // Use same username logic as index.php
  $username = $_SESSION['username'] ?? null;
  $user = current_user();

  $q = isset($_GET['q']) ? trim($_GET['q']) : '';
  $categoryId = isset($_GET['category']) ? intval($_GET['category']) : 0;
  $jobType = isset($_GET['type']) ? trim($_GET['type']) : '';
  $level = isset($_GET['level']) ? trim($_GET['level']) : '';
  $location = isset($_GET['location']) ? trim($_GET['location']) : '';
  $remote = isset($_GET['remote']) ? intval($_GET['remote']) : -1; // -1: all
  $sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';

  // Build where conditions
  $where = [];
  if ($q !== '') {
      $where['OR'] = [
          'jobs.title[~]' => $q,
          'companies.name[~]' => $q,
          'jobs.description[~]' => $q
      ];
  }
  if ($categoryId > 0) {
      $where['jobs.category_id'] = $categoryId;
  }
  if ($jobType !== '') {
      $where['jobs.job_type'] = $jobType;
  }
  if ($level !== '') {
      $where['jobs.experience_level'] = $level;
  }
  if ($location !== '') {
      $where['jobs.location[~]'] = $location;
  }
  if ($remote === 0 || $remote === 1) {
      $where['jobs.is_remote'] = $remote;
  }

  // Sorting
  $order = [ 'jobs.created_at' => 'DESC' ];
  if ($sort === 'salary_desc') {
      $order = [ 'jobs.salary_max' => 'DESC' ];
  } elseif ($sort === 'salary_asc') {
      $order = [ 'jobs.salary_min' => 'ASC' ];
  }

  // Fetch categories for filter
  $categories = $database->select('categories', ['id','name'], [ 'ORDER' => ['name' => 'ASC'] ]);

  // Pagination
  $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
  $perPage = 9; // Fixed 9 records per page for better layout
  $offset = ($page - 1) * $perPage;

  // Count total
  $total = $database->count('jobs', [
    '[>]companies' => ['company_id' => 'id'],
    '[>]categories' => ['category_id' => 'id']
  ], 'jobs.id', $where);
  if (!is_int($total)) { $total = (int)$total; }
  $totalPages = max(1, (int)ceil($total / $perPage));

  // Fetch jobs with company join
  $jobs = $database->select('jobs', [
      '[>]companies' => ['company_id' => 'id'],
      '[>]categories' => ['category_id' => 'id']
  ], [
      'jobs.id',
      'jobs.title',
      'jobs.location',
      'jobs.salary_min',
      'jobs.salary_max',
      'jobs.experience_level',
      'jobs.job_type',
      'jobs.is_remote',
      'jobs.created_at',
      'companies.name(company_name)',
      'categories.name(category_name)'
  ], array_merge($where, [
      'ORDER' => $order,
      'LIMIT' => [$offset, $perPage]
  ]));

  // Get saved jobs for current user
  $savedJobIds = [];
  if ($user) {
      try {
          $savedJobs = $database->select('saved_jobs', 'job_id', ['user_id' => $user['id']]);
          $savedJobIds = array_column($savedJobs, 'job_id');
      } catch (Exception $e) {
          // Table might not exist yet
          $savedJobIds = [];
      }
  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Job Listings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- CSS here -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico"/>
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
      body { background-color:white; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
      .main-container { background: white; margin-bottom: 120px; padding: 30px; width: 100%; }
      .page-title { color: #333; font-weight: 600; font-size: 2rem; margin-bottom: 30px; text-align: center; border-bottom: 3px solid #007bff; padding-bottom: 15px; }

      /* Giảm chiều rộng cột filter */
      .layout { 
        display: grid;
        grid-template-columns: 200px 1fr;  /* giảm từ 320px xuống 240px */
        gap: 30px;
        max-width: 1400px;
        margin: 0 auto;
      }

      .filters-aside { 
        background: #fff; 
        border: 1px solid #e9ecef; 
        border-radius: 12px; 
        padding: 10px;           /* giảm padding */
        height: fit-content; 
        position: sticky; 
        top: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      }

      .filters-aside .title { 
        font-weight: 700; 
        font-size: 20px;       /* nhỏ hơn chút */
        color: #333;
        margin-bottom: 16px; 
        text-align: center;
        padding-bottom: 8px;
        border-bottom: 2px solid #f1f3f5;
      }

      /* Form Elements Styling */
      .form-control, .form-select { 
        border: 1px solid #d1d5db; 
        border-radius: 8px; 
        padding: 2px 6px;       /* giảm padding */
        font-size: 13px;      /* chữ nhỏ hơn */
        background: white; 
        width: 100%;
        height: 40px;            /* giảm từ 60px */
        transition: all 0.2s ease;
        box-sizing: border-box;
      }

      .form-control:focus, .form-select:focus { 
        border-color: #007bff; 
        box-shadow: 0 0 0 3px rgba(0,123,255,0.1); 
        outline: none;
      }

      .btn-primary { 
        background: linear-gradient(135deg, #007bff, #0056b3); 
        border: none; 
        border-radius: 8px; 
        padding: 4px 6px;
        font-weight: 600;
        font-size: 0.85rem;
        width: 100%;
        height: 36px;            
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0,123,255,0.2);
      }

      .btn-outline-secondary { 
        background: linear-gradient(135deg, #dc3545, #c82333); 
        border: none; 
        color: #fff; 
        border-radius: 8px; 
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.8rem;
        width: 100%;
        height: 36px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(220,53,69,0.2);
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
      }
          
      .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #c82333, #a71e2a);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(220,53,69,0.3);
        color: #fff;
        text-decoration: none;
      }

      .mb-2 {
        margin-bottom: 16px;
      }
      
      .mb-3 {
        margin-bottom: 20px;
      }
      
      .d-grid {
        display: grid;
        gap: 12px;
      }
      
      .d-flex {
        display: flex;
        gap: 12px;
      }
      
      .flex-fill {
        flex: 1;
      }

      .jobs-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
      .job-card { background: #fff; border: 1px solid #e9ecef; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; }
      .job-title { font-weight: 600; margin-bottom: 8px; }
      .job-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
      .job-tag { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 4px 8px; font-size: 0.8rem; }
      .job-salary { background: #f8f9fa; border-radius: 6px; padding: 6px 10px; display: inline-block; margin-bottom: 12px; }
      .job-actions { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f3f5; padding-top: 12px; }
      .job-actions .btn-group { display: flex; gap: 8px; align-items: center; }
      .btn-view-details { 
        background: #007bff; 
        color: white; 
        padding: 8px 16px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-size: 0.9rem;
        transition: all 0.2s ease;
      }
      .btn-view-details:hover { 
        background: #0056b3; 
        color: white; 
        text-decoration: none; 
        transform: translateY(-1px);
      }
      .btn-save { 
        background: #b56f05ff; 
        color: white; 
        padding: 8px 12px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .btn-save:hover { 
        background: #b81701ff; 
        color: white; 
        text-decoration: none; 
        transform: translateY(-1px);
      }
      .btn-save.saved { 
        background: #a71e2a; 
        color: white; 
      }
      .btn-save.saved:hover { 
        background: #c83f4dff; 
        color: white; 
      }
      .job-date { 
        font-size: 0.8rem; 
        color: #6c757d; 
        margin-top: 4px; 
      }
      
      /* Responsive Design */
      @media (max-width: 1200px) {
        .jobs-grid { 
          grid-template-columns: repeat(2, 1fr); 
          gap: 20px; 
        }
      }
      
      @media (max-width: 992px) { 
        .layout { 
          grid-template-columns: 1fr; 
          gap: 20px;
          max-width: 100%;
        } 
        .filters-aside { 
          position: static; 
          margin-bottom: 20px;
        }
        .main-container {
          padding: 20px;
          margin-top: 120px;
        }
        .jobs-grid { 
          grid-template-columns: 1fr; 
          gap: 16px; 
        }
      }
      
      @media (max-width: 576px) {
        .filters-aside {
          padding: 16px;
        }
        .form-control, .form-select {
          height: 48px;
          padding: 14px 16px;
        }
        .btn-primary, .btn-outline-secondary {
          height: 48px;
          padding: 14px 20px;
        }
      }
      
    </style>
  </head> 
  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="main-container">
      <div class="layout">
        <aside class="filters-aside">
          <div class="title">Search Jobs</div>
        <form method="get">
            <div class="mb-2">
              <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search jobs or company..." class="form-control">
            </div>
            <div class="mb-2">
              <select name="category" class="form-select">
                <option value="0">All Categories</option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?php echo $c['id']; ?>" <?php echo $categoryId==intval($c['id'])?'selected':''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2">
              <select name="type" class="form-select">
                <option value="">All Types</option>
                <?php foreach (['full-time','part-time','internship','contract'] as $t): ?>
                  <option value="<?php echo $t; ?>" <?php echo $jobType===$t?'selected':''; ?>><?php echo ucfirst($t); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2">
              <select name="level" class="form-select">
                <option value="">All Levels</option>
                <?php foreach (['intern','junior','mid','senior','lead'] as $lv): ?>
                  <option value="<?php echo $lv; ?>" <?php echo $level===$lv?'selected':''; ?>><?php echo ucfirst($lv); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2">
              <select name="remote" class="form-select">
                <option value="-1">All Locations</option>
                <option value="1" <?php echo $remote===1?'selected':''; ?>>Remote</option>
                <option value="0" <?php echo $remote===0?'selected':''; ?>>Onsite</option>
              </select>
            </div>
            <div class="mb-2">
              <select name="sort" class="form-select">
                <option value="newest" <?php echo $sort==='newest'?'selected':''; ?>>Newest</option>
                <option value="salary_desc" <?php echo $sort==='salary_desc'?'selected':''; ?>>Salary High → Low</option>
                <option value="salary_asc" <?php echo $sort==='salary_asc'?'selected':''; ?>>Salary Low → High</option>
              </select>
            </div>
            <div class="mb-3">
              <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="Location" class="form-control">
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary flex-fill" type="submit">Search</button>
              <a href="jobs.php" class="btn btn-outline-secondary text-white text-center flex-fill">Clear Filters</a>
            </div>
        </form>
        </aside>
    
        <section>
      <?php if (!$jobs): ?>
        <div class="no-jobs">
          <h4>No jobs found</h4>
          <p>Try adjusting your search criteria.</p>
        </div>
      <?php else: ?>
        <div class="jobs-grid">
          <?php foreach ($jobs as $job): ?>
            <div class="job-card">
              <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
              <div class="job-company"><?php echo htmlspecialchars($job['company_name']); ?></div>
              <div class="job-tags">
                <span class="job-tag"><?php echo htmlspecialchars($job['location']); ?></span>
                <span class="job-tag"><?php echo $job['is_remote'] ? 'Remote' : 'Onsite'; ?></span>
                <span class="job-tag"><?php echo htmlspecialchars($job['category_name']); ?></span>
                <span class="job-tag"><?php echo ucfirst($job['experience_level']); ?></span>
              </div>
              <div class="job-salary">
                <?php echo ($job['salary_min']||$job['salary_max'])? ("$".(int)$job['salary_min']." - $".(int)$job['salary_max']) : 'Salary: N/A'; ?>
              </div>
              <div class="job-actions">
                <div class="btn-group">
                  <a href="job.php?id=<?php echo $job['id']; ?>" class="btn-view-details">View Details</a>
                  <?php if ($user): ?>
                    <?php $isSaved = in_array($job['id'], $savedJobIds); ?>
                    <button class="btn-save <?php echo $isSaved ? 'saved' : ''; ?>" 
                            onclick="toggleSaveJob(<?php echo $job['id']; ?>, this)"
                            data-job-id="<?php echo $job['id']; ?>">
                      <?php echo $isSaved ? 'Saved' : 'Save'; ?>
                    </button>
                  <?php else: ?>
                    <button class="btn-save" onclick="alert('Please sign in to save your jobs!');">Save</button>
                  <?php endif; ?>
                </div>
                <div class="job-date">Posted: <?php echo date('Y-m-d', strtotime($job['created_at'])); ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav aria-label="pagination" style="margin-left:300px; margin-top:30px;">
            <ul class="pagination">
                  <?php $query = $_GET; unset($query['page']); $buildUrl = function($p) use ($query) { $q = $query; $q['page'] = $p; return 'jobs.php?' . http_build_query($q); }; ?>
              <li class="page-item <?php echo $page<=1?'disabled':''; ?>">
                <a class="page-link" href="<?php echo $buildUrl(max(1,$page-1)); ?>">Previous</a>
              </li>
              <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?php echo $p==$page?'active':''; ?>">
                  <a class="page-link" href="<?php echo $buildUrl($p); ?>"><?php echo $p; ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>">
                <a class="page-link" href="<?php echo $buildUrl(min($totalPages,$page+1)); ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
        </section>
      </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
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
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    
    <script>
    // Save Job Functions
    function toggleSaveJob(jobId, button) {
        const isSaved = button.classList.contains('saved');
        const action = isSaved ? 'unsave' : 'save';
        
        // Show loading state
        const originalText = button.textContent;
        button.textContent = '...';
        button.disabled = true;
        
        const formData = new FormData();
        formData.append('job_id', jobId);
        formData.append('action', action);
        
        fetch('auth/save_job.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.ok) {
                if (action === 'save') {
                    button.classList.add('saved');
                    button.textContent = 'Saved';
                } else {
                    button.classList.remove('saved');
                    button.textContent = 'Save';
                }
            } else {
                console.error('Server error:', data);
                alert('Error: ' + (data.error || 'Failed to save job'));
                button.textContent = originalText;
            }
        })
        .catch(error => {
            console.error('Network/Parse error:', error);
            alert('An error occurred while saving the job: ' + error.message);
            button.textContent = originalText;
        })
        .finally(() => {
            button.disabled = false;
        });
    }
    </script>
    <?php include __DIR__ . '/partials/footer.php'; ?>
  </body>
 </html>


