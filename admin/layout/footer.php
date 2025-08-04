</section>

</main><!-- End #main -->
<!-- ======= Footer ======= -->
<!-- sticky bottom -->
<footer id="footer" class="footer fixed-bottom bg-white">
    <div class="row">
        <div class="copyright col-lg-6">
            &copy; Copyright <strong><span><?= setting('site_name') ?> </span></strong>. All Rights Reserved
        </div>
        <div class="credits col-lg-6">
            Designed by <?= setting('site_name') ?>
        </div>
    </div>
</footer>
<!-- End Footer -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- datatables -->
<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- export -->
<script src="assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets/plugins/jszip/jszip.min.js"></script>
<script src="assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- sweet alert2 bootstrap 4 -->
<script src="assets/plugins/sweetalert2/sweetalert2.min.js"></script>

<!-- select2 theme 2-->
<script src="assets/plugins/select2/js/select2.full.min.js"></script>

<!-- chart Js latest cdn-->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>
<script>
    function logout() {
        Swal.fire({
            title: '<?= translate('Are you sure?') ?>',
            text: "<?= translate('You want to logout?') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<?= translate('Logout') ?>',
            cancelButtonText: '<?= translate('Cancel') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "../logout.php"
            }
        })
    }

    function deleteData(table, id, redirect) {
        Swal.fire({
            title: '<?= translate('Are you sure?') ?>',
            text: "<?= translate('You want to delete this data?') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<?= translate('Delete') ?>',
            cancelButtonText: '<?= translate('Cancel') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "delete.php",
                    type: "POST",
                    data: {
                        table: table,
                        id: id,
                    },
                    dataType: "json",
                    success: function(data) {
                        if (data.status == "success") {
                            Swal.fire(
                                '<?= translate('Deleted!') ?>',
                                '<?= translate('Your data has been deleted.') ?>',
                                'success'
                            ).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = redirect;
                                }
                            })
                        } else {
                            Swal.fire(
                                '<?= translate('Failed!') ?>',
                                'Please try again',
                                'error'
                            )
                        }
                    }
                })
            }
        })
    }

    function changeLanguage(lang) {
        $.ajax({
            url: "../change_language.php",
            type: "POST",
            data: {
                lang: lang
            },
            success: function(response) {
                location.reload();
            }
        });
    }
</script>
</body>

</html>