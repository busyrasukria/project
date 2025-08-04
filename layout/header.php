<?php require_once "config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">



<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= setting('site_name') ?> | <?= translate($title) ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!--<link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  -->

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">


  <!-- font awesome -->
  <link rel="stylesheet" href="admin/assets/plugins/fontawesome-free/css/all.min.css">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <!-- sweet alert2 bootstrap 4 -->
  <link rel="stylesheet" href="admin/assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top ">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="index.php"><?= setting('site_name') ?></a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <a href="index.php" class="logo me-auto">
        <!-- <img src="assets/img/logo.jpg" alt="" class="img-fluid"> -->
      </a>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto <?= $title == 'Home' ? 'active' : '' ?>" href="index.php"><?= translate('Home') ?></a></li>
          <li><a class="nav-link scrollto <?= $title == 'Shop' ? 'active' : '' ?>" href="shop.php"><?= translate('Shop') ?></a></li>
          <li><a class="nav-link scrollto <?= $title == 'About' ? 'active' : '' ?>" href="about.php"><?= translate('About') ?></a></li>
          <!-- CHANGE LANGUAGE -->
          <li hidden class="dropdown"><a href="#"><span><?= translate('Change Language') ?></span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="change_language.php?lang=bm">Bahasa Melayu</a></li>
              <li><a href="change_language.php?lang=en">English</a></li>
            </ul>
          </li>
          <?php if (!isset($_SESSION['customer'])) : ?>
            <li><a class="getstarted scrollto" href="login.php"><?= translate('Login / Register') ?></a></li>
          <?php else : ?>
            <li>
              <a class="nav-link scrollto <?= $title == 'Cart' ? 'active' : '' ?>" href="cart.php">
                <i class="bi bi-cart"></i>
                &nbsp; <?= translate('Cart') ?>&nbsp; &nbsp; <span class="badge bg-danger" id="cart-count"><?= get_user_cart_total() ?></span>
              </a>
            </li>
            <!-- name have dropdown -->
            <li class="dropdown"><a href="#"><span><?= $_SESSION['customer']['user_name'] ?></span> <i class="bi bi-chevron-down"></i></a>
              <ul class="dropdown-menu w-100">
                <li><a href="profile.php"><?= translate('Profile') ?></a></li>
                <li><a href="change-password.php"><?= translate('Change Password') ?></a></li>
                <li><a href="order.php"><?= translate('My Order') ?></a></li>
                <li><a href="membership.php"><?= translate('Membership') ?></a></li>
                <li><a href="#logout.php" onclick="logout('<?= translate('Logout') ?>', '<?= translate('Are you sure?') ?>', '<?= translate('Logout') ?>', '<?= translate('Cancel') ?>')"><?= translate('Logout') ?></a></li>
              </ul>
            </li>
          <?php endif; ?>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  <!-- ======= Hero Section ======= -->
  <?php if ($title == "Home") : ?>

    <section id="hero" class="d-flex align-items-center">

      <div class="container">
        <div class="row">
          <div class="col-lg-6 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
            <h1><?= setting('site_name') ?></h1>
            <h1>Crafted with Care</h1>
            <h2>Comfort and Style for Every Home</h2>
            <div class="d-flex justify-content-center justify-content-lg-start">
              <a href="<?= setting('site_whatsapp') ?>" class="btn-get-started scrollto">Chat Us Now</a>
            </div>
          </div>
          <div class="col-lg-5 order-2 order-lg-3 hero-img" data-aos="zoom-in" data-aos-delay="200">
            <img src="assets/img/hero-img2.png" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section>
    <!-- End Hero -->
  <?php endif; ?>
  <main id="main" class="mt-5">