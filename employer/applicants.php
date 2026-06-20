<?php
session_start();
require_once __DIR__ . '/../auth/helpers.php';
require_role('employer');
$user = current_user();

$jobId = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all'; // all|interviewed|not_interviewed

// Check if ownership column exists
$hasOwnershipColumn = false;
try {
    $stmt = $database->query("SHOW COLUMNS FROM `jobs` LIKE 'posted_by_user_id'");
    $hasOwnershipColumn = $stmt && $stmt->rowCount() > 0;
} catch (Exception $e) {
    $hasOwnershipColumn = false;
}

// Determine owned job IDs (or all jobs if column missing)
if ($hasOwnershipColumn) {
    $ownedJobIds = $database->select('jobs', 'id', ['posted_by_user_id' => $user['id']]);
} else {
    $ownedJobIds = $database->select('jobs', 'id');
}

if ($jobId && $hasOwnershipColumn && !in_array($jobId, $ownedJobIds)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$where = [];
if ($jobId) {
    $where['job_id'] = $jobId;
} else if ($ownedJobIds) {
    $where['job_id'] = $ownedJobIds;
}
if ($filter === 'interviewed') {
    $where['interviewed'] = 1;
} elseif ($filter === 'not_interviewed') {
    $where['interviewed'] = 0;
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Count total applications
$total = 0;
if ($ownedJobIds) {
    $total = $database->count('applications', [
        '[>]jobs' => ['job_id' => 'id']
    ], 'applications.id', [
        'AND' => $where
    ]);
}
$totalPages = max(1, (int)ceil($total / $perPage));

$applications = [];
if ($ownedJobIds) {
    $applications = $database->select('applications', [
        '[>]jobs' => ['job_id' => 'id']
    ], [
        'applications.id',
        'applications.job_id',
        'applications.full_name',
        'applications.email',
        'applications.phone',
        'applications.cv_path',
        'applications.cover_letter',
        'applications.interviewed',
        'applications.interviewed_at',
        'applications.created_at',
        'jobs.title(job_title)'
    ], [
        'AND' => $where,
        'ORDER' => ['applications.created_at' => 'DESC'],
        'LIMIT' => [$offset, $perPage]
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Applicants</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      .view{
        color: blue;
      }
      .badge{
        color:white;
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
    <div class="">
    <div class="container mt-4 mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <h1>Applicants</h1>
        <a class="btn btn-outline-secondary" href="index.php">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
          </a>
      </div>

      <form class="row g-2 mb-3" method="get">
        <div class="col-md-6">
          <select name="filter" class="form-select" onchange="this.form.submit()">
            <option value="all" <?php echo $filter==='all'?'selected':''; ?>>All</option>
            <option value="interviewed" <?php echo $filter==='interviewed'?'selected':''; ?>>Interviewed</option>
            <option value="not_interviewed" <?php echo $filter==='not_interviewed'?'selected':''; ?>>Not interviewed</option>
          </select>
        </div>
      </form>

      <?php if (!$applications): ?>
        <div class="alert alert-info">No applications found.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Job</th>
                <th>Applicant</th>
                <th>Email</th>
                <th>Phone</th>
                <th>CV</th>
                <th>Applied At</th>
                <th>Interviewed</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($applications as $app): ?>
                <tr>
                  <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                  <td><?php echo htmlspecialchars($app['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($app['email']); ?></td>
                  <td><?php echo htmlspecialchars($app['phone'] ?? ''); ?></td>
                  <td>
                    <a href="../<?php echo htmlspecialchars($app['cv_path']); ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                      <i class="fas fa-eye"></i>
                      View CV
                    </a>
                  </td>
                  <td><?php echo htmlspecialchars($app['created_at']); ?></td>
                  <td>
                    <?php if ($app['interviewed']): ?>
                      <span class="badge bg-success">Yes</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">No</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form method="post" action="toggle_interviewed.php" class="d-inline">
                      <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                      <button class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-toggle-on"></i>
                        Toggle
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination Navigation -->
        <?php if ($totalPages > 1): ?>
          <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
              <?php 
              $query = $_GET; 
              unset($query['page']); 
              $buildUrl = function($p) use ($query) { 
                $q = $query; 
                $q['page'] = $p; 
                return 'applicants.php?' . http_build_query($q); 
              }; 
              ?>
              
              <!-- Previous Button -->
              <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $buildUrl(max(1, $page - 1)); ?>">Previous</a>
              </li>
              
              <!-- Page Numbers -->
              <?php 
              $startPage = max(1, $page - 2);
              $endPage = min($totalPages, $page + 2);
              
              if ($startPage > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="<?php echo $buildUrl(1); ?>">1</a>
                </li>
                <?php if ($startPage > 2): ?>
                  <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
              <?php endif; ?>
              
              <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                <li class="page-item <?php echo $p == $page ? 'active' : ''; ?>">
                  <a class="page-link" href="<?php echo $buildUrl($p); ?>"><?php echo $p; ?></a>
                </li>
              <?php endfor; ?>
              
              <?php if ($endPage < $totalPages): ?>
                <?php if ($endPage < $totalPages - 1): ?>
                  <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item">
                  <a class="page-link" href="<?php echo $buildUrl($totalPages); ?>"><?php echo $totalPages; ?></a>
                </li>
              <?php endif; ?>
              
              <!-- Next Button -->
              <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $buildUrl(min($totalPages, $page + 1)); ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    </div>
  </body>
</html>
