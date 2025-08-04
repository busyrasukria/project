</main>

<footer id="footer">

    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-6 footer-contact">
                    <h3>Contact</h3>
                    <strong>Phone: </strong><a href="tel:<?= setting('site_phone_contry') . setting('site_phone_number') ?>"><?= setting('site_phone_contry') . setting('site_phone_number') ?></a>
                    <br><strong>Email: </strong><a href="mailto:<?= setting('site_email') ?>"><?= setting('site_email') ?></a>
                </div>
                <div class="col-lg-3 col-md-6 footer-contact">
                    <h3>Address</h3>
                    <?= setting('site_address1') ?>
                    <?php if (setting('site_address2') != "") : ?><br><?= setting('site_address2') ?><?php endif; ?><br><?= setting('site_address_postcode') ?> <?= setting('site_address_city') ?><br><?= setting('site_address_state') ?> <?= setting('site_address_country') ?>
                </div>
                <div class="col-lg-3 col-md-8 footer-links">
                    <h4>Our Social Networks</h4>
                    <div class="social-links mt-3">
                        <a href="<?= setting('site_whatsapp') ?>" class="whatsapp"><i class="bx bxl-whatsapp"></i> </a>
                        <a href="<?= setting('site_facebook') ?>" class="facebook"><i class="bx bxl-facebook"></i></a>
                        <a href="<?= setting('site_instagram') ?>" class="instagram"><i class="bx bxl-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container footer-bottom clearfix">
        <div class="copyright">
            &copy; Copyright <strong><span><?= setting('site_name') ?></span></strong> All Rights Reserved
        </div>
        <div class="credits">
            Designed by <a href=""><?= setting('site_name') ?> Developer</a>
        </div>
    </div>
</footer><!-- End Footer -->

<div id="preloader"></div>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Vendor JS Files -->
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<!-- sweet alert2 bootstrap 4 -->
<script src="admin/assets/plugins/sweetalert2/sweetalert2.min.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

<!-- custom js -->
<script src="assets/js/custom.js"></script>
</body>

</html>