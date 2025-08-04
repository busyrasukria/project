<?php $title =  "Category List"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_category = "SELECT * FROM category";
$result = mysqli_query($conn, $sql_category);
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12 mb-5 pb-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= translate($title) ?> <button type="button" class="btn btn-primary float-end" onclick="window.location.href='category-add.php'"><?= translate('Add Category') ?></button></h5>
                <?= display_flash_message() ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="category-table">
                        <thead>
                            <tr>
                                <th><?= translate('No.') ?></th>
                                <th><?= translate('Category Name') ?></th>
                                <th class="text-center" style="width: 15%;"><?= translate('Status') ?></th>
                                <th class="text-center" style="width: 15%;"><?= translate('Action') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($result as $category) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $category['category_name'] ?></td>
                                    <td>
                                        <?php if ($category['category_status'] == 1) : ?>
                                            <span class="badge bg-success"><?= translate('Active') ?></span>
                                        <?php else : ?>
                                            <span class="badge bg-danger"><?= translate('Inactive') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="category-edit.php?id=<?= $category['category_id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirm_delete(<?= $category['category_id'] ?>)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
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
                window.location.href = 'admin/category-delete.php?id=' + id;
            }
        })
    }

    $(document).ready(function() {
        $('#category-table').DataTable({
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            "language": {
                "url": "<?= translate('//cdn.datatables.net/plug-ins/1.10.24/i18n/English.json') ?>"
            },
            "initComplete": function() {
                $('.dataTables_filter input[type="search"]').css({
                    'width': '450px',
                    'display': 'inline-block'
                });
            }
        });
    });
</script>