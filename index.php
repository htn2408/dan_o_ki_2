<?php
session_start();
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Job Finder</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="manifest" href="site.webmanifest" />
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico"/>
    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css" />
    <link rel="stylesheet" href="assets/css/price_rangs.css" />
    <link rel="stylesheet" href="assets/css/slicknav.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/magnific-popup.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css" />
    <link rel="stylesheet" href="assets/css/slick.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>

  <body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <main>
      <!-- slider Area Start-->
      <div class="slider-area">
        <!-- Mobile Menu -->
        <div class="slider-active">
          <div
            class="single-slider slider-height d-flex align-items-center"
            data-background="assets/img/hero/h1_hero.jpg"
          >
            <div class="container">
              <div class="row">
                <div class="col-xl-6 col-lg-9 col-md-10">
                  <div class="hero__caption">
                    <h1>Find the most exciting startup jobs</h1>
                  </div>
                </div>
              </div>
              <!-- Search Box -->
              <div class="row">
                <div class="col-xl-8">
                  <!-- form -->
                 
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- slider Area End-->
      <!-- Our Services Start -->
      <div class="our-services section-pad-t30">
        <div class="container">
          <!-- Section Tittle -->
          <div class="row">
            <div class="col-lg-12">
              <div class="section-tittle text-center">
                <span>FEATURED TOURS Packages</span>
                <h2>Browse Top Categories</h2>
              </div>
            </div>
          </div>
          <div class="row d-flex justify-contnet-center">
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=5">
                <div class="single-services text-center mb-30">
                  <div class="services-ion">
                    <span class="fa-solid fa-landmark"></span>
                  </div>
                  <div class="services-cap">
                    <h5><a href="jobs.php">Government & Public Sector</a></h5>
                    <span>(653)</span>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=1">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-laptop-code">
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">IT & Software</a></h5>
                  <span>(858)</span>
                </div>
                </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=3">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-coins"></span> 
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">Finance</a></h5>
                  <span>(145)</span>
                </div>
              </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=2">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-bullhorn">
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">Marketing</a></h5>
                  <span>(870)</span>
                </div>
                </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=4">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-heart-pulse"></span>
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">Healthcare</a></h5>
                  <span>(123)</span>
                </div>
                </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=1">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-microchip">
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">IT & Software</a></h5>
                  <span>(876)</span>
                </div>
              </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=5">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-scale-balanced">
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">Government & Public Sector</a></h5>
                  <span>(545)</span>
                </div>
                </a>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
              <a href="jobs.php?q=&category=2">
              <div class="single-services text-center mb-30">
                <div class="services-ion">
                  <span class="fa-solid fa-chart-line">
                </div>
                <div class="services-cap">
                  <h5><a href="jobs.php">Marketing</a></h5>
                  <span>(234)</span>
                </div>
              </div>
              </a>
            </div>
          </div>
          <!-- More Btn -->
          <!-- Section Button -->
          <div class="row">
            <div class="col-lg-12">
              <div class="browse-btn2 text-center mt-50">
                <a href="jobs.php" class="border-btn2"
                  >Browse All Sectors</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Our Services End -->
      <!-- Online CV Area Start -->
      <div
        class="online-cv cv-bg section-overly pt-90 pb-120"
        data-background="assets/img/gallery/cv_bg.jpg"
      >
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xl-10">
              <div class="cv-caption text-center">
                <p class="pera1">FEATURED TOURS Packages</p>
                <p class="pera2">Make a Difference with Your Online Resume!</p>
                <a href="jobs.php" class="border-btn2 border-btn4">Upload your cv</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Online CV Area End-->
      <!-- Featured_job_start -->
      <section class="featured-job-area feature-padding">
        <div class="container">
          <!-- Section Tittle -->
          <div class="row">
            <div class="col-lg-12">
              <div class="section-tittle text-center">
                <span>Recent Job</span>
                <h2>Featured Jobs</h2>
              </div>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-xl-10">
              <!-- Items are static per template -->
            </div>
          </div>
        </div>
      </section>
      <!-- Featured_job_end -->
      <!-- How  Apply Process Start-->
      <div
        class="apply-process-area apply-bg pt-150 pb-150"
        data-background="assets/img/gallery/how-applybg.png"
      >
        <div class="container">
          <!-- Section Tittle -->
          <div class="row">
            <div class="col-lg-12">
              <div class="section-tittle white-text text-center">
                <span>Apply process</span>
                <h2>How it works</h2>
              </div>
            </div>
          </div>
          <!-- Apply Process Caption -->
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="single-process text-center mb-30">
                <div class="process-ion">
                  <span class="flaticon-search"></span>
                </div>
                <div class="process-cap">
                  <h5>1. Search a job</h5>
                  <p>
                    Sorem spsum dolor sit amsectetur adipisclit, seddo eiusmod
                    tempor incididunt ut laborea.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="single-process text-center mb-30">
                <div class="process-ion">
                  <span class="flaticon-curriculum-vitae"></span>
                </div>
                <div class="process-cap">
                  <h5>2. Apply for job</h5>
                  <p>
                    Sorem spsum dolor sit amsectetur adipisclit, seddo eiusmod
                    tempor incididunt ut laborea.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="single-process text-center mb-30">
                <div class="process-ion">
                  <span class="flaticon-tour"></span>
                </div>
                <div class="process-cap">
                  <h5>3. Get your job</h5>
                  <p>
                    Sorem spsum dolor sit amsectetur adipisclit, seddo eiusmod
                    tempor incididunt ut laborea.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- How  Apply Process End-->

      <!-- Support Company Start-->
      <div class="support-company-area support-padding fix pt-5 pb-5">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-xl-6 col-lg-6 pr-5">
              <div class="right-caption">
                <!-- Section Tittle -->
                <div class="section-tittle section-tittle2">
                  <span>What we are doing</span>
                  <h2>24k Talented people are getting Jobs</h2>
                </div>
                <div class="support-caption">
                  <p class="pera-top">
                    Mollit anim laborum duis au dolor in voluptate velit ess
                    cillum dolore eu lore dsu quality mollit anim laborumuis au
                    dolor in voluptate velit cillum.
                  </p>
                  <p>
                    Mollit anim laborum.Duis aute irufg dhjkolohr in re
                    voluptate velit esscillumlore eu quife nrulla parihatur.
                    Excghcepteur signjnt occa cupidatat non inulpadeserunt
                    mollit aboru. temnthp incididbnt ut labore mollit anim
                    laborum suis aute.
                  </p>
                  <a href="jobs.php" class="btn post-btn">Employer Dashboard</a>
                </div>
              </div>
            </div>
            <div class="col-xl-6 col-lg-6 pl-5">
              <div class="support-location-img">
                <img src="assets/img/service/support-img.jpg" alt="" />
                <div class="support-img-cap text-center">
                  <p>Since</p>
                  <span>1994</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Support Company End-->
    </main>
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/price_rangs.js"></script>

    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>

    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
  </body>
</html>

