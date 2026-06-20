<?php
session_start();
require_once __DIR__ . '/../auth/helpers.php';
require_role('seeker');
$user = current_user();
$username = $_SESSION['username'] ?? null;

$apps = $database->select('applications', [
  '[>]jobs' => ['job_id' => 'id'],
  '[>]companies' => ['jobs.company_id' => 'id']
], [
  'applications.id',
  'applications.created_at',
  'applications.interviewed',
  'jobs.id(job_id)',
  'jobs.title(job_title)',
  'jobs.location(job_location)',
  'jobs.job_type',
  'companies.name(company_name)'
], [
  'applications.seeker_user_id' => $user['id'],
  'ORDER' => ['applications.created_at' => 'DESC']
]);
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="utf-8" />
    <title>My Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="manifest" href="../site.webmanifest" />
    <link rel="shortcut icon" type="image/x-icon" href="../assets/img/favicon.ico" />
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="../assets/css/flaticon.css" />
    <link rel="stylesheet" href="../assets/css/price_rangs.css" />
    <link rel="stylesheet" href="../assets/css/slicknav.css" />
    <link rel="stylesheet" href="../assets/css/animate.min.css" />
    <link rel="stylesheet" href="../assets/css/magnific-popup.css" />
    <link rel="stylesheet" href="../assets/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="../assets/css/themify-icons.css" />
    <link rel="stylesheet" href="../assets/css/slick.css" />
    <link rel="stylesheet" href="../assets/css/nice-select.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
      body { background: #f8f9fb; }
      .container-narrow { max-width: 1000px; margin: 40px auto; padding: 0 16px; }
      .card-elevated { background: #fff; border: 0; border-radius: 14px; box-shadow: 0 12px 30px rgba(16,24,40,.08); }
      .card-body-xl { padding: 24px; }
      .badge-soft { background: #eef2ff; color: #4338ca; }
      /* Unified chip styles for badges/buttons */
      .badge-chip { display: inline-block; padding: 6px 12px; font-size: 12px; line-height: 1; border-radius: 999px; font-weight: 600; }
      .badge-muted { background: #eef2f7; color: #475569; }
      .badge-success { background: #eaf7ef; color: #166534; }
      .badge-warning { background: #fff4e5; color: #b54708; }
      .btn-chip { padding: 7px 14px; font-size: 13px; border-radius: 999px; }
    </style>
  </head>
  <body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <div class="container-narrow" style="margin-top: 120px;">
      <h1 class="mb-3">Application history</h1>
      <?php if (!$apps): ?>
        <div class="alert alert-info">You have not applied for any jobs yet.</div>
      <?php else: ?>
        <div class="card card-elevated">
          <div class="card-body card-body-xl">
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Location</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Toggle</th>
                    <th>Date</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($apps as $a): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($a['job_title']); ?></td>
                      <td><?php echo htmlspecialchars($a['company_name']); ?></td>
                      <td><?php echo htmlspecialchars($a['job_location']); ?></td>
                      <td><span class="badge-chip badge-muted"><?php echo htmlspecialchars($a['job_type']); ?></span></td>
                      <td>
                        <?php if ($a['interviewed']): ?>
                          <span class="badge-chip badge-success">Interviewed</span>
                        <?php else: ?>
                          <span class="badge-chip badge-warning">Not interview</span>
                        <?php endif; ?>
                      </td>
                      <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($a['created_at']))); ?></td>
                      <!-- <td><a class="btn btn-outline-primary btn-chip" href="job.php?id=<?php echo (int)$a['job_id']; ?>">View</a></td> -->
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <!-- JS (match site bundle) -->
    <script src="../assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="../assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/jquery.slicknav.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/slick.min.js"></script>
    <script src="../assets/js/price_rangs.js"></script>
    <script src="../assets/js/wow.min.js"></script>
    <script src="../assets/js/animated.headline.js"></script>
    <script src="../assets/js/jquery.magnific-popup.js"></script>
    <script src="../assets/js/jquery.scrollUp.min.js"></script>
    <script src="../assets/js/jquery.nice-select.min.js"></script>
    <script src="../assets/js/jquery.sticky.js"></script>
    <script src="../assets/js/contact.js"></script>
    <script src="../assets/js/jquery.form.js"></script>
    <script src="../assets/js/jquery.validate.min.js"></script>
    <script src="../assets/js/mail-script.js"></script>
    <script src="../assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="../assets/js/plugins.js"></script>
    <script src="../assets/js/main.js"></script>
  </body>
</html>
