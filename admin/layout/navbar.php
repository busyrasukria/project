<nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

        <!-- change language -->
        <li class="nav-item dropdown">
            <a hidden class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                <i class="bi bi-globe"></i>
                <?= translate('Change Language') ?>
            </a><!-- End Language Icon -->

            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow language">
                <li class="dropdown-header">
                    <?= translate('Change Language') ?>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>

                <li class="dropdown-item">
                    <a href="#" class="d-flex align-items-center" onclick="changeLanguage('en')">
                        <img src="assets/img/flags/us.png" alt="Flag" width="100" height="50">
                        <span class="ms-2">English</span>
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li class="dropdown-item">
                    <a href="#" class="d-flex align-items-center" onclick="changeLanguage('bm')">
                        <img src="assets/img/flags/malaysia.jpeg" alt="Flag" width="100" height="50">
                        <span class="ms-2">Malay</span>
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>
            </ul>
        </li>
        <!-- End Notification Nav -->
        <li class="nav-item dropdown pe-3">
            <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                <img src="../assets/img/profile/<?= get_user_by_id($_SESSION['user']['user_id'])['user_image'] ?>" alt="Profile" class="rounded-circle">
                <span class="d-none d-md-block dropdown-toggle ps-2"><?= $_SESSION['user']['user_name'] ?></span>
            </a><!-- End Profile Iamge Icon -->
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="profile.php">
                        <i class="bi bi-person"></i>
                        <span><?= translate('My Profile') ?></span>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item d-flex align-items-center" href="change-password.php">
                        <i class="bi bi-lock"></i>
                        <span><?= translate('Change Password') ?></span>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <!-- settings -->
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="setting.php">
                        <i class="bi bi-gear"></i>
                        <span><?= translate('Settings') ?></span>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="#" onclick="logout()">
                        <i class="bi bi-box-arrow-right"></i>
                        <span><?= translate('Logout') ?></span>
                    </a>
                </li>
            </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

    </ul>
</nav><!-- End Icons Navigation -->