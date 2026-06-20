<?php
session_start();
require_once __DIR__ . "/../auth/helpers.php";
require_role('employer');
$user = current_user();

// Check if user has company_id
if (!$user || !$user['company_id']) {
    echo "<div class='alert alert-danger'>Error: Your account is not properly linked to a company. Please contact administrator.</div>";
    exit;
}

// Helper to check column existence
$hasOwnershipColumn = false;
try {
    $stmt = $database->query("SHOW COLUMNS FROM `jobs` LIKE 'posted_by_user_id'");
    $hasOwnershipColumn = $stmt && $stmt->rowCount() > 0;
} catch (Exception $e) {
    $hasOwnershipColumn = false;
}

// Pagination settings
$perPage = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

// Get jobs for employer's company
$totalJobs = (int)$database->count('jobs', [ 'company_id' => $user['company_id'] ]);
$totalPages = max(1, (int)ceil($totalJobs / $perPage));
$jobs = $database->select('jobs', '*', [
    'company_id' => $user['company_id'],
    'ORDER' => ['created_at' => 'DESC'],
    'LIMIT' => [$offset, $perPage]
]);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Employer Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body { background: #f8f9fa; }
      .card { border: 0; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
      .table-responsive { border-radius: 0.375rem; }
      .pagination { margin-bottom: 0; }
      .page-info { color: #6c757d; font-size: 0.875rem; }
      .aside { position: sticky; top: 20px; }
      
      /* User Profile Dropdown Styles */
      .user-profile {
        position: relative;
        display: inline-block;
      }
      
      .user-avatar {
        width: 40px;
        height: 40px;
        background: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
      }
      
      .user-avatar:hover {
        background: #0056b3;
        border-color: #004085;
        transform: translateY(-1px);
      }
      
      .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: #f8f9fa;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        min-width: 280px;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        margin-top: 12px;
        border: 1px solid #e9ecef;
      }
      
      .user-dropdown.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
      }
      
      .user-info {
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
        gap: 16px;
        background: white;
        border-radius: 12px 12px 0 0;
      }
      
      .user-info-avatar {
        width: 48px;
        height: 48px;
        background: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 18px;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
      }
      
      .user-details h6 {
        margin: 0;
        font-weight: 700;
        color: #333;
        font-size: 16px;
        line-height: 1.2;
      }
      
      .user-details small {
        color: #6c757d;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        font-weight: 500;
        margin-top: 2px;
        display: block;
      }
      
      .dropdown-menu {
        list-style: none;
        margin: 0;
        padding: 0;
        background: white;
      }
      
      .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
      }
      
      .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #333;
        text-decoration: none;
      }
      
      .dropdown-item.logout {
        color: #dc3545;
        border-top: 1px solid #e9ecef;
        margin-top: 0;
        font-weight: 600;
        background: white;
        border-radius: 0 0 12px 12px;
      }
      
      .dropdown-item.logout:hover {
        background-color: #f8d7da;
        color: #721c24;
      }
      
      .dropdown-item i {
        width: 18px;
        text-align: center;
        font-size: 16px;
      }
      
      .dropdown-item.logout i {
        color: #dc3545;
      }
      
      .dropdown-footer {
        padding: 12px 16px;
        border-top: 1px solid #e9ecef;
        background-color: #f8f9fa;
        border-radius: 0 0 12px 12px;
      }
      
      .dropdown-footer .btn {
        font-size: 13px;
        font-weight: 500;
        padding: 8px 12px;
        border-radius: 6px;
        transition: all 0.2s ease;
      }
      
      .dropdown-footer .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
      }
      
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
    </style>
  </head>
  <body>  
    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h1>Employer Dashboard</h1>
          <?php 
          $userCompany = $database->get('companies', ['name', 'location'], ['id' => $user['company_id']]);
          if ($userCompany): 
          ?>
            <p class="text-muted mb-0">
              <i class="fas fa-building"></i> 
              <strong><?php echo htmlspecialchars($userCompany['name']); ?></strong>
              <?php if ($userCompany['location']): ?>
                - <?php echo htmlspecialchars($userCompany['location']); ?>
              <?php endif; ?>
            </p>
          <?php endif; ?>
        </div>
        <div class="user-profile">
          <div class="user-avatar" onclick="toggleDropdown()">
            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
          </div>
            <div class="user-dropdown" id="userDropdown">
              <div class="user-info">
                <div class="user-info-avatar">
                  <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                  <h6><?php echo htmlspecialchars($user['username']); ?></h6>
                  <small>EMPLOYER</small>
                </div>
              </div>
              <ul class="dropdown-menu">
                <li>
                  <a href="../auth/logout.php" class="dropdown-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                  </a>
                </li>
              </ul>
              <div class="dropdown-footer">
                <a href="../auth/logout.php" class="btn btn-danger btn-sm w-100">
                  <i class="fas fa-sign-out-alt"></i>
                  Logout
                </a>
              </div>
            </div>
        </div>
      </div>
      <hr>
      <?php if (!$hasOwnershipColumn): ?>
        <div class="alert alert-warning">System update required: please run <code>php auth/migrate.php</code> to enable job ownership and applicants filtering.</div>
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-lg-9">
          <?php if (!$jobs): ?>
            <div class="alert alert-info">No jobs yet.</div>
          <?php else: ?>
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h5>My Jobs</h5>
                <span class="page-info">
                  Showing <?php echo $offset + 1; ?>-<?php echo min($offset + $perPage, $totalJobs); ?> of <?php echo $totalJobs; ?> jobs
                </span>
              </div>
              <div class="table-responsive">
                <table class="table table-striped mb-0">
                  <thead>
                    <tr>
                      <th>Title</th>
                      <th>Location</th>
                      <th>Type</th>
                      <th>Level</th>
                      <th>Salary</th>
                      <th>Created</th>
                      <th>Applicants</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($jobs as $j): ?>
                      <tr>
                        <td>
                          <strong><?php echo htmlspecialchars($j['title']); ?></strong>
                          <?php if ($j['is_remote']): ?>
                            <span class="badge bg-success ms-1">Remote</span>
                          <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($j['location']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($j['job_type'])); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($j['experience_level'])); ?></td>
                        <td>
                          <?php if ($j['salary_min'] || $j['salary_max']): ?>
                            $<?php echo (int)$j['salary_min']; ?> - $<?php echo (int)$j['salary_max']; ?>
                          <?php else: ?>
                            <span class="text-muted">Not specified</span>
                          <?php endif; ?>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($j['created_at'])); ?></td>
                        <td>
                          <a class="btn btn-outline-secondary btn-sm" href="applicants.php?job_id=<?php echo (int)$j['id']; ?>">
                            <i class="fas fa-eye"></i>
                            View
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <?php if ($totalPages > 1): ?>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <nav aria-label="Jobs pagination">
                    <ul class="pagination pagination-sm mb-0">
                      <?php
                        $query = $_GET;
                        unset($query['page']);
                        $buildUrl = function($p) use ($query) {
                          $q = $query;
                          $q['page'] = $p;
                          return '?' . http_build_query($q);
                        };
                      ?>
                      <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $buildUrl(max(1, $page - 1)); ?>">Previous</a>
                      </li>
                      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?php echo $p == $page ? 'active' : ''; ?>">
                          <a class="page-link" href="<?php echo $buildUrl($p); ?>"><?php echo $p; ?></a>
                        </li>
                      <?php endfor; ?>
                      <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $buildUrl(min($totalPages, $page + 1)); ?>">Next</a>
                      </li>
                    </ul>
                  </nav>
                  <span class="page-info">
                    Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                  </span>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="col-lg-3">
          <div class="card aside">
            <div class="card-header"><strong>Manage</strong></div>
            <div class="list-group list-group-flush">
              <a class="list-group-item list-group-item-action" href="index.php">📄 My Jobs</a>
              <a class="list-group-item list-group-item-action" href="post.php">➕ Post a Job</a>
              <a class="list-group-item list-group-item-action" href="applicants.php">👥 Applicants</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      function toggleDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('show');
      }

      // Close dropdown when clicking outside
      document.addEventListener('click', function(event) {
        const userProfile = document.querySelector('.user-profile');
        const dropdown = document.getElementById('userDropdown');
        
        if (!userProfile.contains(event.target)) {
          dropdown.classList.remove('show');
        }
      });

      // Close dropdown when pressing Escape key
      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          document.getElementById('userDropdown').classList.remove('show');
        }
      });
    </script>
  </body>
</html>


