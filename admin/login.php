<?php require_once "../config/db.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $error = [];

    if (empty($username)) {
        $error['username'] = translate('Username is required');
    }

    if (empty($password)) {
        $error['password'] = translate('Password is required');
    }

    if (empty($error)) {
        $sql = "SELECT * FROM users WHERE user_username = '$username' OR user_email = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['user_password']) && $user['user_role'] == 'admin') {
                $_SESSION['user'] = $user;
                redirect('index.php');
            } else {
                $error['password'] = translate('Password is incorrect');
            }
        } else {
            $error['username'] = translate('Username is incorrect');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title><?= setting('site_name') ?> | Login</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

    <main>
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="index.php" class="logo d-flex align-items-center w-auto">
                                    <!-- <img src="assets/img/logo.png" alt=""> -->
                                    <!-- <span class="d-none d-lg-block">NiceAdmin</span> -->
                                </a>
                            </div><!-- End Logo -->
                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                                        <p class="text-center small">Enter your username & password to login</p>
                                    </div>

                                    <form class="row g-3" action="" method="post">
                                        <?= display_flash_message() ?>
                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text" id="inputGroupPrepend">@</span>
                                                <input type="text" name="username" class="form-control" id="yourUsername" value="<?= isset($username) ? $username : '' ?>">
                                            </div>
                                            <?php if (isset($error['username'])) : ?>
                                                <span class="text-danger"><?= $error['username'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" id="yourPassword">
                                            <?php if (isset($error['password'])) : ?>
                                                <span class="text-danger"><?= $error['password'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit">Login</button>
                                        </div>
                                        <div class="col-12">
                                            <p class="small mb-0">Don't have account? <a href="../register.php">Create an account</a></p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="credits">
                                Designed by Luxurey.Co
                            </div>

                        </div>
                    </div>
                </div>

            </section>

        </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="assets/plugins/jquery/jquery.min.js') ?>"></script>
    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- datatables -->
    <script src="assets/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
    <!-- export -->
    <script src="assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="assets/plugins/jszip/jszip.min.js') ?>"></script>
    <script src="assets/plugins/pdfmake/pdfmake.min.js') ?>"></script>
    <script src="assets/plugins/pdfmake/vfs_fonts.js') ?>"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.print.min.js') ?>"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.colVis.min.js') ?>"></script>

    <!-- sweet alert2 bootstrap 4 -->
    <script src="assets/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>

    <!-- select2 theme 2-->
    <script src="assets/plugins/select2/js/select2.full.min.js') ?>"></script>
    <!-- Template Main JS File -->
    <script src="assets/js/main.js') ?>"></script>

</body>

</html>