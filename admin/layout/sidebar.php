    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item ">
                <a class="nav-link " href="index.php">
                    <i class="bi bi-grid"></i>
                    <span><?= translate('Dashboard') ?></span>
                </a>
            </li><!-- End Dashboard Nav -->

            <!-- membership -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="membership-list.php">
                    <i class="bi bi-person"></i>
                    <span><?= translate('Membership') ?></span>
                </a>
            </li><!-- End Membership Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#customer-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-person"></i>
                    <span><?= translate('Customer') ?></span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="customer-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="customer.php">
                            <i class="bi bi-circle"></i><span><?= translate('Customer List') ?></span>
                        </a>
                    </li>
                </ul>
            </li><!-- End Customer Nav -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#order-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-cart"></i>
                    <span><?= translate('Order') ?></span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="order-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="order.php">
                            <i class="bi bi-circle"></i><span><?= translate('Order List') ?></span>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- category -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#category-nav" data-bs-toggle="collapse" href="#">
                    <i class="fas fa-cubes"></i>
                    <span><?= translate('Category') ?></span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="category-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="category-add.php">
                            <i class="bi bi-circle"></i><span><?= translate('Category Registration') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="category.php">
                            <i class="bi bi-circle"></i><span><?= translate('Category List') ?></span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#product-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-droplet"></i>
                    <span><?= translate('Product') ?></span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="product-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <a href="product-add.php">
                        <i class="bi bi-circle"></i><span><?= translate('Product Registration') ?></span>
                    </a>

                    <a href="product.php">
                        <i class="bi bi-circle"></i><span><?= translate('Product List') ?></span>
                    </a>
                </ul>
            </li><!-- End product section -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="report.php">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span><?= translate('Report') ?></span>
                </a>
            </li><!-- End Profile Page Nav -->
            <!-- logout -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i>
                    <span><?= translate('Logout') ?></span>
                </a>
            </li>
        </ul>
    </aside> <!-- End Sidebar-->