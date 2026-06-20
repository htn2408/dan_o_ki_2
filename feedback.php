<?php
session_start();
require_once __DIR__ . "/auth/db.php";
require_once __DIR__ . "/auth/helpers.php";

// Ensure $username is available for header partial
$username = $_SESSION['username'] ?? null;

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = max(1, min(5, intval($_POST['rating'] ?? 0)));
    $text = trim($_POST['message'] ?? '');
    $userId = null;
    if (!empty($_SESSION['username'])) {
        $u = $database->get('users', ['id'], ['username' => $_SESSION['username']]);
        if ($u) { $userId = $u['id']; }
    }
    $database->insert('feedback', [
        'user_id' => $userId,
        'rating'  => $rating,
        'message' => $text
    ]);
    $message = 'Thank you for your feedback!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta http-equiv="x-ua-compatible" content="ie=edge" />
<title>Feedback</title>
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
<link rel="stylesheet" href="assets/css/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
<style>
  body { background: #f8f9fb; }
  .page-wrap { max-width: 900px; margin: 40px auto; padding: 0 16px; }
  .page-title { font-weight: 700; color: #212529; margin-bottom: 16px; }
  .card-elevated { background: #fff; border: 0; border-radius: 14px; box-shadow: 0 12px 30px rgba(16,24,40,.08); overflow: hidden; }
  .card-body-xl { padding: 28px; }
  .help-text { color: #6c757d; margin-top: 6px; font-size: 0.925rem; }
  .form-control { padding: 12px 14px; border-radius: 10px; border-color: #dee2e6; }
  .form-control:focus { border-color: #6ea8fe; box-shadow: 0 0 0 .2rem rgba(13,110,253,.15); }
  .btn-gradient { background: linear-gradient(135deg,#ff416c 0%,#ff4b2b 100%); border: 0; padding: 16px 40px; border-radius: 10px; font-weight: 600; font-size: 20px; }
  .btn-gradient:hover { filter: brightness(0.95); }
  .rating-row { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; }
  .rating-label { font-weight: 600; color: #495057; font-size: 30px; }
  .stars .star {
    font-size: 32px;
    cursor: pointer;
    color: #ddd;
    transition: color 0.2s;
  }
  .stars .star.hover,
  .stars .star.selected {
    color: #f59f00;
  }
  .help-text{
    margin: 20px 20px;
    text-align: center;
  }
</style>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<div style="margin-bottom: 100px;">
  <div class="page-wrap" style="margin-top: 50px;">
    <h1 class="page-title">Feedback</h1>
    <?php if ($message): ?>
      <div class="alert alert-success mb-4"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card card-elevated">
      <div class="card-body card-body-xl">
        <form method="post" class="row g-3">
          <div class="col-12">
            <div class="rating-row">
              <label class="rating-label">Rating</label>
              <div class="stars" id="star-container">
                <span data-value="1" class="star">★</span>
                <span data-value="2" class="star">★</span>
                <span data-value="3" class="star">★</span>
                <span data-value="4" class="star">★</span>
                <span data-value="5" class="star">★</span>
              </div>
              <input type="hidden" name="rating" id="rating" required>
            </div>
          </div>
          <div class="col-12" style="margin-top:30px;">
            <textarea id="message" class="form-control" name="message" rows="10"
              placeholder="Share your thoughts, suggestions or issues..."></textarea>
            <div class="help-text">We appreciate your time. Your feedback helps us improve JobHive.</div>
          </div>
          <div class="col-12 d-flex justify-content-center">
            <button class="btn btn-gradient text-white">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const stars = document.querySelectorAll('#star-container .star');
  const hidden = document.getElementById('rating');
  let current = 0;

  stars.forEach(star => {
    star.addEventListener('mouseenter', () => {
      const val = +star.dataset.value;
      highlight(val);
    });
    star.addEventListener('mouseleave', () => {
      highlight(current);
    });
    star.addEventListener('click', () => {
      current = +star.dataset.value;
      hidden.value = current;
      highlight(current);
    });
  });

  function highlight(n) {
    stars.forEach(s => {
      s.classList.toggle('hover', +s.dataset.value <= n);
      s.classList.toggle('selected', +s.dataset.value <= n);
    });
  }
});
</script>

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
