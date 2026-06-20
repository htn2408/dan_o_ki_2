<?php
session_start();
require_once __DIR__ . "/../auth/helpers.php";
require_role('admin');
$user = current_user();
$activeTab = isset($_GET['tab']) && in_array($_GET['tab'], ['users','jobs','feedback']) ? $_GET['tab'] : 'users';

// Handle Users CRUD (Add/Update/Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($activeTab === 'users') && ($_POST['scope'] ?? '') === 'users') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $database->delete('users', ['id' => $id]);
        }
        header('Location: ?tab=users');
        exit;
    }
    if ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = in_array($_POST['role'] ?? 'seeker', ['admin','employer','seeker']) ? $_POST['role'] : 'seeker';
        if ($username && $email && $password) {
            if (!$database->has('users', ['OR' => ['username' => $username, 'email' => $email]])) {
                $database->insert('users', [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'role' => $role
                ]);
            }
        }
        header('Location: ?tab=users');
        exit;
    }
    if ($action === 'update') {
        $id = intval($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = in_array($_POST['role'] ?? 'seeker', ['admin','employer','seeker']) ? $_POST['role'] : 'seeker';
        $password = $_POST['password'] ?? '';
        if ($id > 0 && $username && $email) {
            // Ensure unique username/email (excluding current record)
            $exists = $database->has('users', [
                'AND' => [
                    'id[!]' => $id,
                    'OR' => [ 'username' => $username, 'email' => $email ]
                ]
            ]);
            if (!$exists) {
                $data = [ 'username' => $username, 'email' => $email, 'role' => $role ];
                if ($password !== '') { $data['password'] = $password; }
                $database->update('users', $data, ['id' => $id]);
            }
        }
        header('Location: ?tab=users');
        exit;
    }
}

// Search functionality
$userSearch = isset($_GET['user_search']) ? trim($_GET['user_search']) : '';
$userRoleFilter = isset($_GET['user_role']) ? trim($_GET['user_role']) : '';

// Pagination settings
$usersPerPage = isset($_GET['users_per_page']) ? max(5, min(50, intval($_GET['users_per_page']))) : 10;
$usersPage = isset($_GET['users_page']) ? max(1, intval($_GET['users_page'])) : 1;
$usersOffset = ($usersPage - 1) * $usersPerPage;

$jobsPerPage = isset($_GET['jobs_per_page']) ? max(5, min(50, intval($_GET['jobs_per_page']))) : 10;
$jobsPage = isset($_GET['jobs_page']) ? max(1, intval($_GET['jobs_page'])) : 1;
$jobsOffset = ($jobsPage - 1) * $jobsPerPage;

$feedbackPerPage = isset($_GET['feedback_per_page']) ? max(5, min(50, intval($_GET['feedback_per_page']))) : 10;
$feedbackPage = isset($_GET['feedback_page']) ? max(1, intval($_GET['feedback_page'])) : 1;
$feedbackOffset = ($feedbackPage - 1) * $feedbackPerPage;

// Users data + counts with search
$userWhere = [];
if ($userSearch !== '') {
    $userWhere['OR'] = [
        'username[~]' => $userSearch,
        'email[~]' => $userSearch
    ];
}
if ($userRoleFilter !== '') {
    $userWhere['role'] = $userRoleFilter;
}

$totalUsers = (int)$database->count('users', $userWhere);
$users = $database->select('users', ['id','username','email','role'], array_merge($userWhere, [
  'ORDER' => ['id' => 'ASC'],
  'LIMIT' => [$usersOffset, $usersPerPage]
]));
$usersTotalPages = max(1, (int)ceil($totalUsers / $usersPerPage));

// Jobs data + counts
$totalJobs = (int)$database->count('jobs');
$jobs = $database->select('jobs', [
    '[>]companies' => ['company_id' => 'id'],
    '[>]categories' => ['category_id' => 'id']
], [
    'jobs.id','jobs.title','jobs.location','jobs.job_type','jobs.experience_level','jobs.created_at',
    'companies.name(company_name)',
    'categories.name(category_name)'
], [ 'ORDER' => ['jobs.created_at' => 'DESC'], 'LIMIT' => [$jobsOffset, $jobsPerPage] ]);
$jobsTotalPages = max(1, (int)ceil($totalJobs / $jobsPerPage));

// Feedback with pagination
$totalFeedback = (int)$database->count('feedback');
$feedback = $database->select('feedback', [
    '[>]users' => ['user_id' => 'id']
], [
    'feedback.id','feedback.rating','feedback.message','feedback.created_at',
    'users.username'
], [ 
    'ORDER' => ['feedback.created_at' => 'DESC'], 
    'LIMIT' => [$feedbackOffset, $feedbackPerPage] 
]);
$feedbackTotalPages = max(1, (int)ceil($totalFeedback / $feedbackPerPage));
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <style>
      body { background:#f7f8fb; }
      .page-header { padding:24px 0 8px; margin-bottom:8px; }
      .card { border:0; box-shadow:0 10px 24px rgba(31,38,135,0.12); border-radius:14px; backdrop-filter: blur(6px); }
      .table thead th { background:#fafbff; position:sticky; top:0; z-index:1; }
      .badge { text-transform:capitalize; }
      .layout { display:flex; gap:24px; align-items:flex-start; }
      .sidebar { width:260px; position:sticky; top:16px; height:calc(100vh - 120px); border-radius:16px; padding:16px; background:linear-gradient(180deg,#ffffff 0%, #f1f4ff 100%); box-shadow:0 10px 24px rgba(50,50,93,.08), 0 4px 8px rgba(0,0,0,.03); }
      .sidebar .title { font-weight:700; letter-spacing:.2px; margin:4px 0 12px; color:#0d1b2a; }
      .sidebar .list-group { gap:10px; display:flex; flex-direction:column; }
      .sidebar .list-group-item { border:1px solid #e8ecff; border-radius:10px; margin:0; padding:.65rem .9rem; color:#0d1b2a; background:#fff; transition:all .2s ease; }
      .sidebar .list-group-item:hover { transform:translateY(-1px); box-shadow:0 6px 14px rgba(0,0,0,.06); }
      .sidebar .list-group-item.active { background:#0d6efd; border-color:#0d6efd; color:#fff; box-shadow:0 8px 18px rgba(13,110,253,.35); }
      .content { flex:1; }
      .actions-col { width: 160px; }
      
      /* Modal improvements */
      .modal {
        z-index: 1050;
      }
      .modal-backdrop {
        z-index: 1040;
      }
      .modal-dialog {
        margin: 1.75rem auto;
      }
      .modal-content {
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      }
      .modal-header {
        border-bottom: 1px solid #dee2e6;
        padding: 1rem 1.5rem;
      }
      .modal-body {
        padding: 1.5rem;
      }
      .modal-footer {
        border-top: 1px solid #dee2e6;
        padding: 1rem 1.5rem;
      }
      .close {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1;
        color: #000;
        text-shadow: 0 1px 0 #fff;
        opacity: 0.5;
        background: transparent;
        border: 0;
        padding: 0;
        margin: -1rem -1rem -1rem auto;
      }
      .close:hover {
        color: #000;
        text-decoration: none;
        opacity: 0.75;
      }
      .close:focus {
        outline: 0;
      }
      
      /* Fix for potential scrollbar issues */
      body.modal-open {
        overflow: hidden;
      }
      
      /* Button improvements */
      .btn {
        transition: all 0.2s ease-in-out;
      }
      .btn:hover {
        transform: translateY(-1px);
      }
      
      /* Role badge improvements */
      .badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        text-transform: capitalize;
      }
      .badge.bg-secondary {
        background-color: #6c757d !important;
        color: #fff !important;
      }
      .badge.bg-primary {
        background-color: #0d6efd !important;
        color: #fff !important;
      }
      .badge.bg-success {
        background-color: #198754 !important;
        color: #fff !important;
      }
      .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000 !important;
      }
      .badge.bg-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
      }
      .badge.bg-info {
        background-color: #0dcaf0 !important;
        color: #000 !important;
      }
      
      /* Search box styling */
      .search-box {
        background: #fff;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      .search-box .form-control {
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
      }
      .search-box .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      }
      
      /* Star Rating */
      .star-rating {
        display: inline-flex;
        align-items: center;
        gap: 2px;
      }
      .star {
        color: #ffc107;
        font-size: 1.1rem;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
      }
      .star.empty {
        color: #e9ecef;
      }
      .rating-text {
        margin-left: 8px;
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
      }
    </style>
  </head>
  <body>
    <div class="container page-header">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">Admin Dashboard</h1>
        <div>
          <a class="btn btn-outline-danger" href="../auth/logout.php">Logout</a>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="layout">
        <aside class="sidebar">
          <div class="title">Management</div>
          <div class="list-group">
            <?php $q=$_GET; $q['tab']='users'; ?>
            <a class="list-group-item list-group-item-action <?php echo $activeTab==='users'?'active text-white':''; ?>" href="?<?php echo http_build_query($q); ?>">Users</a>
            <?php $q['tab']='jobs'; ?>
            <a class="list-group-item list-group-item-action <?php echo $activeTab==='jobs'?'active text-white':''; ?>" href="?<?php echo http_build_query($q); ?>">Jobs</a>
            <?php $q['tab']='feedback'; ?>
            <a class="list-group-item list-group-item-action <?php echo $activeTab==='feedback'?'active text-white':''; ?>" href="?<?php echo http_build_query($q); ?>">Feedback</a>
          </div>
        </aside>
        <div class="content">
        <?php if ($activeTab === 'users'): ?>
        <div class="col-12">
          <!-- Search Box -->
          <div class="search-box">
            <form method="get" class="row g-2">
              <input type="hidden" name="tab" value="users">
              <div class="col-md-4">
                <input type="text" name="user_search" value="<?php echo htmlspecialchars($userSearch); ?>" 
                       placeholder="Search by username or email..." class="form-control">
              </div>
              <div class="col-md-2">
                <select name="user_role" class="form-control">
                  <option value="">All Roles</option>
                  <option value="admin" <?php echo $userRoleFilter==='admin'?'selected':''; ?>>Admin</option>
                  <option value="employer" <?php echo $userRoleFilter==='employer'?'selected':''; ?>>Employer</option>
                  <option value="seeker" <?php echo $userRoleFilter==='seeker'?'selected':''; ?>>Seeker</option>
                </select>
              </div>
              <div class="col-md-2">
                <select name="users_per_page" class="form-control">
                  <?php foreach ([5,10,20,30,50] as $pp): ?>
                    <option value="<?php echo $pp; ?>" <?php echo $usersPerPage==$pp?'selected':''; ?>><?php echo $pp; ?>/page</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                  <i class="fas fa-search"></i> Search
                </button>
              </div>
              <div class="col-md-2">
                <a href="?tab=users" class="btn btn-outline-secondary w-100">
                  <i class="fas fa-times"></i> Clear
                </a>
              </div>
            </form>
          </div>
          
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title h5 mb-0">
                Users 
                <?php if ($userSearch || $userRoleFilter): ?>
                  <small class="text-muted">(<?php echo $totalUsers; ?> results)</small>
                <?php endif; ?>
              </h3>
              <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddUser">
                  <i class="fas fa-plus"></i> Add User
                </button>
              </div>
            </div>
            <div class="table-responsive" style="max-height:420px;">
              <table class="table table-striped align-middle mb-0">
                <thead>
                  <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th class="actions-col">Actions</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($users as $u): ?>
                    <tr>
                      <td><?php echo (int)$u['id']; ?></td>
                      <td><?php echo htmlspecialchars($u['username']); ?></td>
                      <td><?php echo htmlspecialchars($u['email']); ?></td>
                      <td>
                        <?php 
                        $roleClass = 'bg-secondary';
                        switch($u['role']) {
                            case 'admin': $roleClass = 'bg-danger'; break;
                            case 'employer': $roleClass = 'bg-primary'; break;
                            case 'seeker': $roleClass = 'bg-success'; break;
                        }
                        ?>
                        <span class="badge <?php echo $roleClass; ?>"><?php echo htmlspecialchars($u['role']); ?></span>
                      </td>
                      <td>
                        <button 
                          class="btn btn-sm btn-outline-primary me-1"
                          data-toggle="modal" data-target="#modalEditUser"
                          data-id="<?php echo (int)$u['id']; ?>"
                          data-username="<?php echo htmlspecialchars($u['username'], ENT_QUOTES); ?>"
                          data-email="<?php echo htmlspecialchars($u['email'], ENT_QUOTES); ?>"
                          data-role="<?php echo htmlspecialchars($u['role'], ENT_QUOTES); ?>"
                        >Edit</button>
                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this user?');">
                          <input type="hidden" name="scope" value="users">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                          <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <nav aria-label="Users pagination">
                <ul class="pagination pagination-sm mb-0">
                  <?php
                    $q = $_GET; 
                    $q['tab'] = 'users';
                    $q['users_page'] = max(1,$usersPage-1); 
                    $q['users_per_page'] = $usersPerPage;
                    $q['user_search'] = $userSearch;
                    $q['user_role'] = $userRoleFilter;
                    echo '<li class="page-item '.($usersPage<=1?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Prev</a></li>';
                    for ($p=1; $p<=$usersTotalPages; $p++) {
                      $q['users_page']=$p;
                      echo '<li class="page-item '.($p==$usersPage?'active':'').'"><a class="page-link" href="?'.http_build_query($q).'">'.$p.'</a></li>';
                    }
                    $q['users_page'] = min($usersTotalPages,$usersPage+1);
                    echo '<li class="page-item '.($usersPage>=$usersTotalPages?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Next</a></li>';
                  ?>
                </ul>
              </nav>
              <span class="text-muted small">
                Showing <?php echo $usersOffset + 1; ?>-<?php echo min($usersOffset + $usersPerPage, $totalUsers); ?> of <?php echo $totalUsers; ?> users
              </span>
            </div>
          </div>
        </div>

        <!-- Add User Modal -->
        <div class="modal fade" id="modalAddUser" tabindex="-1" role="dialog" aria-labelledby="modalAddUserLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalAddUserLabel">Add User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form method="post">
                <input type="hidden" name="scope" value="users">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input class="form-control" name="username" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control" name="role">
                      <option value="seeker">Seeker</option>
                      <option value="employer">Employer</option>
                      <option value="admin">Admin</option>
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Create</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Edit User Modal -->
        <div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog" aria-labelledby="modalEditUserLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditUserLabel">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form method="post">
                <input type="hidden" name="scope" value="users">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input class="form-control" name="username" id="edit_username" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="edit_email" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">New Password (optional)</label>
                    <input type="password" class="form-control" name="password" placeholder="Leave blank to keep current">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control" name="role" id="edit_role">
                      <option value="seeker">Seeker</option>
                      <option value="employer">Employer</option>
                      <option value="admin">Admin</option>
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Save</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php elseif ($activeTab === 'jobs'): ?>
        <div class="col-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title h5 mb-0">Jobs</h3>
              <div class="d-flex align-items-center gap-2"></div>
            </div>
            <div class="table-responsive" style="max-height:420px;">
              <table class="table table-striped align-middle mb-0">
                <thead>
                  <tr><th>ID</th><th>Title</th><th>Company</th><th>Category</th><th>Location</th><th>Type</th><th>Level</th><th>Created</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($jobs as $j): ?>
                    <tr>
                      <td><?php echo (int)$j['id']; ?></td>
                      <td><?php echo htmlspecialchars($j['title']); ?></td>
                      <td><?php echo htmlspecialchars($j['company_name']); ?></td>
                      <td><?php echo htmlspecialchars($j['category_name']); ?></td>
                      <td><?php echo htmlspecialchars($j['location']); ?></td>
                      <td><?php echo htmlspecialchars($j['job_type']); ?></td>
                      <td><?php echo htmlspecialchars($j['experience_level']); ?></td>
                      <td><?php echo htmlspecialchars($j['created_at']); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <nav aria-label="Jobs pagination">
                <ul class="pagination pagination-sm mb-0">
                  <?php
                    $q = $_GET; $q['jobs_page'] = max(1,$jobsPage-1); $q['jobs_per_page']=$jobsPerPage;
                    echo '<li class="page-item '.($jobsPage<=1?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Prev</a></li>';
                    for ($p=1; $p<=$jobsTotalPages; $p++) {
                      $q['jobs_page']=$p;
                      echo '<li class="page-item '.($p==$jobsPage?'active':'').'"><a class="page-link" href="?'.http_build_query($q).'">'.$p.'</a></li>';
                    }
                    $q['jobs_page'] = min($jobsTotalPages,$jobsPage+1);
                    echo '<li class="page-item '.($jobsPage>=$jobsTotalPages?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Next</a></li>';
                  ?>
                </ul>
              </nav>
              <span class="text-muted small"></span>
            </div>
          </div>
        </div>
        <?php else: ?>
        <div class="col-12">
          <!-- Feedback Controls -->
          <div class="search-box">
            <form method="get" class="row g-2">
              <input type="hidden" name="tab" value="feedback">
              <div class="col-md-3">
                <select name="feedback_per_page" class="form-control">
                  <?php foreach ([5,10,20,30,50] as $pp): ?>
                    <option value="<?php echo $pp; ?>" <?php echo $feedbackPerPage==$pp?'selected':''; ?>><?php echo $pp; ?>/page</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                  <i class="fas fa-refresh"></i> Refresh
                </button>
              </div>
              <div class="col-md-7">
                <span class="text-muted">
                  Showing <?php echo $feedbackOffset + 1; ?>-<?php echo min($feedbackOffset + $feedbackPerPage, $totalFeedback); ?> of <?php echo $totalFeedback; ?> feedback entries
                </span>
              </div>
            </form>
          </div>
          
          <div class="card mb-5">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title h5 mb-0">
                Feedback 
                <small class="text-muted">(<?php echo $totalFeedback; ?> total)</small>
              </h3>
            </div>
            <div class="table-responsive" style="max-height:420px;">
              <table class="table table-striped align-middle mb-0">
                <thead>
                  <tr><th>ID</th><th>User</th><th>Rating</th><th>Message</th><th>Created</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($feedback as $f): ?>
                    <tr>
                      <td><?php echo (int)$f['id']; ?></td>
                      <td>
                        <?php if ($f['username']): ?>
                          <span class="badge bg-primary"><?php echo htmlspecialchars($f['username']); ?></span>
                        <?php else: ?>
                          <span class="badge bg-secondary">Guest</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div class="star-rating">
                          <?php 
                          $rating = (int)$f['rating'];
                          for ($i = 1; $i <= 5; $i++): 
                          ?>
                            <span class="star <?php echo $i <= $rating ? '' : 'empty'; ?>">★</span>
                          <?php endfor; ?>
                          <span class="rating-text">(<?php echo $rating; ?>/5)</span>
                        </div>
                      </td>
                      <td>
                        <div style="max-width: 300px; word-wrap: break-word;">
                          <?php echo htmlspecialchars($f['message']); ?>
                        </div>
                      </td>
                      <td>
                        <small class="text-muted">
                          <?php echo date('M j, Y', strtotime($f['created_at'])); ?><br>
                          <?php echo date('H:i', strtotime($f['created_at'])); ?>
                        </small>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <nav aria-label="Feedback pagination">
                <ul class="pagination pagination-sm mb-0">
                  <?php
                    $q = $_GET; 
                    $q['tab'] = 'feedback';
                    $q['feedback_page'] = max(1,$feedbackPage-1); 
                    $q['feedback_per_page'] = $feedbackPerPage;
                    echo '<li class="page-item '.($feedbackPage<=1?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Prev</a></li>';
                    for ($p=1; $p<=$feedbackTotalPages; $p++) {
                      $q['feedback_page']=$p;
                      echo '<li class="page-item '.($p==$feedbackPage?'active':'').'"><a class="page-link" href="?'.http_build_query($q).'">'.$p.'</a></li>';
                    }
                    $q['feedback_page'] = min($feedbackTotalPages,$feedbackPage+1);
                    echo '<li class="page-item '.($feedbackPage>=$feedbackTotalPages?'disabled':'').'"><a class="page-link" href="?'.http_build_query($q).'">Next</a></li>';
                  ?>
                </ul>
              </nav>
              <span class="text-muted small">
                Page <?php echo $feedbackPage; ?> of <?php echo $feedbackTotalPages; ?>
              </span>
            </div>
          </div>
        </div>
        <?php endif; ?>
        </div>
      </div>
    </div>
  </body>
 </html>
  <script src="../assets/js/vendor/jquery-1.12.4.min.js"></script>
  <script src="../assets/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      // Handle Edit User Modal
      $('#modalEditUser').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var username = button.data('username');
        var email = button.data('email');
        var role = button.data('role');
        $('#edit_id').val(id);
        $('#edit_username').val(username);
        $('#edit_email').val(email);
        $('#edit_role').val(role);
      });

      // Clear Add User Modal when closed
      $('#modalAddUser').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
      });

      // Clear Edit User Modal when closed
      $('#modalEditUser').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
      });

      // Handle form submission with loading state
      $('form').on('submit', function() {
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Processing...');
        
        // Re-enable button after 3 seconds as fallback
        setTimeout(function() {
          submitBtn.prop('disabled', false).text(originalText);
        }, 3000);
      });

      // Auto-submit search form when role filter changes
      $('select[name="user_role"], select[name="users_per_page"], select[name="feedback_per_page"]').on('change', function() {
        $(this).closest('form').submit();
      });

      // Clear search functionality
      $('.btn[href*="tab=users"]').on('click', function() {
        $('input[name="user_search"]').val('');
        $('select[name="user_role"]').val('');
      });
    });
  </script>


