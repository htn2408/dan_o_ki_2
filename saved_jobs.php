<?php
session_start();
require_once __DIR__ . '/auth/helpers.php';
require_login();

$user = current_user();

// Pagination settings
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 6; // 6 jobs per page
$offset = ($page - 1) * $perPage;

// Count total saved jobs
$total = 0;
try {
    $total = $database->count('saved_jobs', [
        '[>]jobs' => ['job_id' => 'id']
    ], 'saved_jobs.id', [
        'saved_jobs.user_id' => $user['id']
    ]);
} catch (Exception $e) {
    $total = 0;
}
$totalPages = max(1, (int)ceil($total / $perPage));

// Get saved jobs for current user with pagination
$savedJobs = [];
try {
    $savedJobs = $database->select('saved_jobs', [
        '[>]jobs' => ['job_id' => 'id'],
        '[>]companies' => ['jobs.company_id' => 'id'],
        '[>]categories' => ['jobs.category_id' => 'id']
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
        'categories.name(category_name)',
        'saved_jobs.created_at(saved_at)'
    ], [
        'saved_jobs.user_id' => $user['id'],
        'ORDER' => ['saved_jobs.created_at' => 'DESC'],
        'LIMIT' => [$offset, $perPage]
    ]);
} catch (Exception $e) {
    $savedJobs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Saved Jobs - JobHive</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body { background: #f8f9fa; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
      .main-container { background: white; margin: 20px auto; padding: 30px; max-width: 1200px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
      .page-title { color: #333; font-weight: 600; font-size: 2rem; margin-bottom: 30px; text-align: center; border-bottom: 3px solid #007bff; padding-bottom: 15px; }
      .jobs-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
      .job-card { background: #fff; border: 1px solid #e9ecef; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; }
      .job-title { font-weight: 600; margin-bottom: 8px; }
      .job-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
      .job-tag { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 4px 8px; font-size: 0.8rem; }
      .job-salary { background: #f8f9fa; border-radius: 6px; padding: 6px 10px; display: inline-block; margin-bottom: 12px; }
      .job-actions { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f3f5; padding-top: 12px; }
      .job-actions-buttons { display: flex; gap: 10px; align-items: center; }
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
      .btn-remove { 
        background: #dc3545; 
        color: white; 
        padding: 8px 12px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .btn-remove:hover { 
        background: #c82333; 
        color: white; 
        text-decoration: none; 
        transform: translateY(-1px);
      }
      .job-date { 
        font-size: 0.8rem; 
        color: #6c757d; 
        margin-top: 4px; 
      }
      .saved-date {
        font-size: 0.8rem;
        color: #28a745;
        font-weight: 500;
      }
      
      /* Footer spacing */
      .main-container {
        margin-bottom: 100px; /* Add space before footer */
      }
      
      /* Pagination styling */
      .pagination {
        margin-top: 40px;
        margin-bottom: 40px;
      }
      
      .pagination .page-link {
        color: #007bff;
        border-color: #dee2e6;
        padding: 0.5rem 0.75rem;
        margin: 0 2px;
        border-radius: 6px;
        transition: all 0.2s ease;
      }
      
      .pagination .page-link:hover {
        color: #0056b3;
        background-color: #e9ecef;
        border-color: #adb5bd;
      }
      
      .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
      }
      
      .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
      }
    </style>
  </head>
  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <div class="main-container">
      <h1 class="page-title"><i class="fas fa-bookmark"></i> Saved Jobs</h1>
      
      <?php if (!$savedJobs): ?>
        <div class="text-center py-5">
          <i class="fas fa-bookmark fa-3x text-muted mb-3"></i>
          <h4>No saved jobs yet</h4>
          <p class="text-muted">Start saving jobs you're interested in!</p>
          <a href="jobs.php" class="btn btn-primary">Browse Jobs</a>
        </div>
      <?php else: ?>
        <div class="jobs-grid">
          <?php foreach ($savedJobs as $job): ?>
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
                <div class="job-actions-buttons">
                  <a href="job.php?id=<?php echo $job['id']; ?>" class="btn-view-details">View Details</a>
                  <button class="btn-remove" onclick="removeSavedJob(<?php echo $job['id']; ?>, this)">Remove</button>
                </div>
                <div>
                  <div class="job-date">Posted: <?php echo date('Y-m-d', strtotime($job['created_at'])); ?></div>
                  <div class="saved-date">Saved: <?php echo date('Y-m-d', strtotime($job['saved_at'])); ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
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
                return 'saved_jobs.php?' . http_build_query($q); 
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
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <script>
    function removeSavedJob(jobId, button) {
        if (!confirm('Are you sure you want to remove this job from your saved list?')) {
            return;
        }
        
        // Show loading state
        const originalText = button.textContent;
        button.textContent = '...';
        button.disabled = true;
        
        const formData = new FormData();
        formData.append('job_id', jobId);
        formData.append('action', 'unsave');
        
        fetch('auth/save_job.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                // Remove the job card from the page
                button.closest('.job-card').remove();
                
                // Check if no more jobs left on current page
                const remainingJobs = document.querySelectorAll('.job-card');
                if (remainingJobs.length === 0) {
                    // Check if we're on page 1, if so show "no saved jobs" message
                    const currentPage = new URLSearchParams(window.location.search).get('page') || '1';
                    if (currentPage === '1') {
                        location.reload(); // Reload to show "no saved jobs" message
                    } else {
                        // Go to previous page
                        const prevPage = Math.max(1, parseInt(currentPage) - 1);
                        window.location.href = `saved_jobs.php?page=${prevPage}`;
                    }
                }
            } else {
                alert('Error: ' + (data.error || 'Failed to remove job'));
                button.textContent = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while removing the job');
            button.textContent = originalText;
        })
        .finally(() => {
            button.disabled = false;
        });
    }
    </script>
  </body>
</html>
