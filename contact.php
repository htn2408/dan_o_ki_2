<?php
session_start();
require_once __DIR__ . '/auth/db.php';

// Make $username for header nav
$username = $_SESSION['username'] ?? null;

// Ensure table exists (in case migration hasn't been run)
try {
    $stmt = $database->query("SHOW TABLES LIKE 'contact_messages'");
    if (!$stmt || $stmt->rowCount() === 0) {
        $database->query(
            "CREATE TABLE IF NOT EXISTS contact_messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                email VARCHAR(150) NOT NULL,
                subject VARCHAR(200) DEFAULT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }
} catch (Exception $e) {
    // noop; Medoo will throw again if DB not available
}

$flash = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') { $errors[] = 'Name is required'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required'; }
    if ($message === '') { $errors[] = 'Message is required'; }

    if (!$errors) {
        $database->insert('contact_messages', [
            'name' => $name,
            'email' => $email,
            'subject' => $subject ?: null,
            'message' => $message
        ]);
        $flash = 'Thanks! Your message has been sent.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Contact Us</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico"/>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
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
      .container-narrow { max-width: 900px; margin: 40px auto; padding: 0 16px; }
      .card-elevated { background: #fff; border: 0; border-radius: 14px; box-shadow: 0 12px 30px rgba(16,24,40,.08); overflow: hidden; }
      .card-body-xl { padding: 28px; }
      .page-title { font-weight: 700; margin-bottom: 16px; }
      .form-control, .form-select { padding: 12px 14px; border-radius: 10px; border-color: #dee2e6; }
      .form-control:focus { border-color: #6ea8fe; box-shadow: 0 0 0 .2rem rgba(13,110,253,.15); }
      .btn-gradient { background: linear-gradient(135deg,#3b82f6 0%, #6366f1 100%); border: 0; padding: 52px 22px; border-radius: 10px; font-weight: 500; font-size: 20px; }
      .btn-gradient:hover { filter: brightness(0.95); }
    </style>
  </head>
  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div style="margin-bottom: 100px;">
    <div class="container-narrow" style="margin-top: 50px;">
      <h1 class="page-title">Contact Us</h1>
      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <?php echo htmlspecialchars(implode('\n', $errors)); ?>
        </div>
      <?php endif; ?>
      <?php if ($flash): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
      <?php endif; ?>

      <div class="card card-elevated">
        <div class="card-body card-body-xl">
          <form method="post" class="row g-3">
            <div class="col-md-6 mb-3">
              <label class="form-label">Your Name</label>
              <input name="name" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Subject</label>
              <input name="subject" class="form-control" placeholder="Optional">
            </div>
            <div class="col-12">
              <label class="form-label mb-3">Message</label>
              <textarea name="message" class="form-control" rows="6" placeholder="Write your inquiry or feedback..." required></textarea>
            </div>
            <div class="col-12 d-flex justify-content-center mt-4">
              <button class="btn btn-gradient text-white btn-lg px-5 py-3">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>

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
