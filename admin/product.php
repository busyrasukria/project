<?php $title =  "Product List"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_product = "SELECT * FROM product";
$result = mysqli_query($conn, $sql_product);
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12 mb-5 pb-5 col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= translate($title) ?> <button type="button" class="btn btn-primary float-end" onclick="window.location.href='product-add.php'"><?= translate('Add Product') ?></button></h5>
                <?= display_flash_message() ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="product-table">
                        <thead>
                            <tr>
                                <th><?= translate('Product Name') ?></th>
                                <th><?= translate('Unit Price (RM)') ?></th>
                                <th><?= translate('Product Description') ?></th>
                                <th><?= translate('Product Image') ?></th>
                                <th><?= translate('Quantity') ?></th>
                                <th><?= translate('Status') ?></th>
                                <th class="text-center"><?= translate('Action') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result as $product) : ?>
                                <tr>
                                    <td><?= $product['product_name'] ?></td>
                                    <td><?= $product['product_price'] ?></td>
                                    <td><?= nl2br(htmlentities($product['product_description'])) ?></td>
                                    <td>
                                        <?php if ($product['product_image'] && file_exists('../assets/img/product/' . $product['product_image'])) : ?>
                                            <img src="../assets/img/product/<?= $product['product_image'] ?>" alt="<?= $product['product_name'] ?>" width="100">
                                        <?php else : ?>
                                            <img src="../assets/img/product/no-image.png" alt="<?= $product['product_name'] ?>" width="100">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($product['product_quantity'] <= 0) : ?>
                                            <span class="badge bg-danger"><?= $product['product_quantity'] ?></span>
                                        <?php elseif ($product['product_quantity'] <= 15) : ?>
                                            <span class="badge bg-warning"><?= $product['product_quantity'] ?></span>
                                        <?php else : ?>
                                            <span class="badge bg-success"><?= $product['product_quantity'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($product['product_status'] == 1) : ?>
                                            <span class="badge bg-success"><?= translate('Active') ?></span>
                                        <?php else : ?>
                                            <span class="badge bg-danger"><?= translate('Inactive') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <!-- manage stock -->
                                        <button type="button" class="btn btn-sm btn-info" onclick="window.location.href='product-stock.php?id=<?= $product['product_id'] ?>'"><i class="fas fa-box-open"></i></button>
                                        <a href="product-edit.php?id=<?= $product['product_id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirm_delete(<?= $product['product_id'] ?>)"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <br>
        <br>
    </div>
</div>

<?php include "layout/footer.php"; ?>

<script>
    function confirm_delete(id) {
        Swal.fire({
            title: '<?= translate('Are you sure?') ?>',
            text: '<?= translate('You wont be able to revert this!') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<?= translate('Yes, delete it!') ?>',
            confirmButtonColor: '#d33',
            cancelButtonText: '<?= translate('No, cancel!') ?>',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'product-delete.php?id=' + id;
            }
        })
    }
    $(document).ready(function() {
        $('#product-table').DataTable({
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
        $('#product-table2').DataTable({
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "<?= translate('All') ?>"]
            ],
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            // chnage privous and next button
            "language": {
                "paginate": {
                    "previous": "<?= translate('Previous') ?>",
                    "next": "<?= translate('Next') ?>"
                },
                "search": "<?= translate('Search') ?>",
                // No data available in table
                "zeroRecords": "<?= translate('No data available in table') ?>",
                // Showing 0 to 0 of 0 entries
                "info": "<?= translate('Showing') ?> _START_ <?= translate('to') ?> _END_ <?= translate('of') ?> _TOTAL_ <?= translate('entries') ?>",
                // Showing 0 to 0 of 0 entries (filtered from _MAX_ total entries)
                "infoFiltered": "(<?= translate('filtered from') ?> _MAX_ <?= translate('total entries') ?>)",
                // Showing 0 to 0 of 0 entries (filtered from 1 total entry)
                "infoEmpty": "<?= translate('Showing') ?> 0 <?= translate('to') ?> 0 <?= translate('of') ?> 0 <?= translate('entries') ?>",
            },
            // resize search size
            "initComplete": function() {
                $('.dataTables_filter input[type="search"]').css({
                    'width': '450px',
                    'display': 'inline-block'
                });
            }
        });
    });
</script>