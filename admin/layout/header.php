<?php require_once('../config/db.php'); ?>
<?php
if (isset($_SESSION['user']['user_role']) && $_SESSION['user']['user_role'] != 'admin') {
    set_flash_message(translate('You are not allowed to access this page'), 'danger');
    redirect('../login.php');
} else if (!isset($_SESSION['user'])) {
    set_flash_message(translate('You are not allowed to access this page'), 'danger');
    redirect('../login.php');
}
$year = $_GET['year'] ?? date('Y');
$month = $_GET['month'] ?? date('m');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title><?= setting('site_name') ?> | <?= $title ?></title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <!-- font awesome -->
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- datatable -->
    <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- sweet alert2 bootstrap 4 -->
    <link rel="stylesheet" href="assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

    <!-- select2 bootsrap 4 -->
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="index.php" class="logo d-flex align-items-center">
                <span class="d-none d-lg-block">Admin</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->

        <?php include "layout/navbar.php"; ?>

    </header> <!-- End Header -->

    <?php include "layout/sidebar.php"; ?>

    <main id="main" class="main">
        <!-- Page Title -->
        <div class="pagetitle">
            <h1>
                <?= translate($title) ?>
                <?php if ($title == 'Dashboard'): ?>
                    <form action="" method="get" class="d-inline float-end" >
                    <!-- style="width: 520px;" -->
                        <div class="input-group">
                            <select name="year" class="form-select">
                                <?php for ($i = 2025; $i <= date('Y'); $i++) : ?>
                                    <option value="<?= $i ?>" <?= isset($year) && $year == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                            <!-- <select name="month" class="form-select">
                                <option value=""><?= translate('Select Month') ?></option>
                                <?php for ($i = 1; $i <= 12; $i++) : ?>
                                    <option value="<?= $i ?>" <?= isset($month) && $month == $i ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $i, 1)) ?></option>
                                <?php endfor; ?>
                            </select> -->
                            <button type="submit" class="btn btn-primary"><?= translate('Filter') ?></button>
                        </div>
                    </form>
                <?php endif; ?>
            </h1>
            <nav>
                <ol class="breadcrumb">
                    <?php if ($title != 'Dashboard') : ?>
                        <li class="breadcrumb-item"><a href="index.php"><?= translate('Dashboard') ?></a></li>
                        <li class="breadcrumb-item active"><?= translate($title) ?></li>
                    <?php endif; ?>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->

        <section class="section dashboard">