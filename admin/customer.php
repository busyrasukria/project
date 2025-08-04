<?php $title = "Customer"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql = "SELECT * FROM `users`  JOIN `states` ON `users`.`user_state_id` = `states`.`state_id` WHERE `user_role` = 'customer' AND `user_deleted_at` IS NULL";
$result = mysqli_query($conn, $sql);
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate('Customer List') ?>
                </h4>
            </div>
            <div class="card-body">
                <?= display_flash_message() ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="customer-table">
                        <thead>
                            <tr>
                                <th scope="col"><?= translate('No.') ?></th>
                                <th scope="col"><?= translate('Name') ?></th>
                                <th scope="col"><?= translate('Phone Number') ?></th>
                                <th scope="col"><?= translate('Address') ?></th>
                                <th scope="col"><?= translate('Email') ?></th>
                                <th scope="col"><?= translate('Status Membership') ?></th>
                                <th scope="col"><?= translate('Request Membership Change') ?></th>
                                <th scope="col"><?= translate('Action') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result as $key => $row) : ?>
                                <tr>
                                    <td class="align-middle text-center"><?= $key + 1 ?></td>
                                    <td class="align-middle text-center"><?= $row['user_name'] ?></td>
                                    <td class="align-middle text-center"><?= $row['user_phone'] ?></td>
                                    <td class="align-middle text-center">
                                        <?= $row['user_address'] ?> <br> <?= $row['user_postcode'] ?> <?= $row['user_city'] ?><br><?= $row['state_name'] ?></td>
                                    <td class="align-middle text-center">
                                        <?= $row['user_email'] ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php
                                        $user_id = $row['user_id'];

                                        $sql_membership = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$user_id' AND `user_membership_status` = '1'
                                        ORDER BY `user_membership_user_id` DESC LIMIT 1";
                                        $result_membership = $conn->query($sql_membership);
                                        $row_membership = $result_membership->fetch_assoc();
                                        if ($row_membership) {
                                            $user_membership_id = $row_membership['user_membership_membership_id'];
                                            $sql_membership_name = "SELECT * FROM `membership` WHERE `membership_id` = '$user_membership_id'";
                                            $result_membership_name = $conn->query($sql_membership_name);
                                            $row_membership_name = $result_membership_name->fetch_assoc();
                                            if ($row_membership_name['membership_id'] == 1) {
                                                echo '<span class="badge bg-secondary">' . $row_membership_name['membership_name'] . '</span>';
                                            } elseif ($row_membership_name['membership_id'] == 2) {
                                                echo '<span class="badge bg-info">' . $row_membership_name['membership_name'] . '</span>';
                                            } elseif ($row_membership_name['membership_id'] == 3) {
                                                echo '<span class="badge bg-warning text-dark">' . $row_membership_name['membership_name'] . '</span>';
                                            } else if ($row_membership_name['membership_id'] == 4) {
                                                echo '<span class="badge bg-success">' . $row_membership_name['membership_name'] . '</span>';
                                            }
                                        } else {
                                            echo '<span class="badge bg-secondary">No Membership</span>';
                                        }
                                        ?>
                                    <td class="align-middle text-center">
                                        <?php
                                        $sql_membership = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$user_id' AND `user_membership_status` = '2' ";
                                        $result_membership = $conn->query($sql_membership);
                                        ?>
                                        <?php if ($result_membership->num_rows > 0) : ?>
                                            <span class="badge bg-success">Request Membership Change</span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary">No Request</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-secondary dropdown-toggle"
                                                type="button"
                                                id="dropdownMenuButton"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <?= translate('Action') ?>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li>
                                                    <a class="dropdown-item" href="membership.php?id=<?= $row['user_id'] ?>">
                                                        <i class="fas fa-certificate"></i> <?= translate('Membership') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="customer-edit.php?id=<?= $row['user_id'] ?>">
                                                        <i class="fas fa-edit"></i> <?= translate('Edit') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item" onclick="confirm_delete(<?= $row['user_id'] ?>)">
                                                        <i class="fas fa-trash-alt"></i> <?= translate('Delete') ?>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
<script>
    $(document).ready(function() {
        $('#customer-table').DataTable({
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            "language": {
                "url": "<?= translate('//cdn.datatables.net/plug-ins/1.10.24/i18n/English.json') ?>"
            },
        });
    });

    function confirm_delete(id) {
        Swal.fire({
            title: '<?= translate('Are you sure?') ?>',
            text: '<?= translate('You wont be able to revert this!') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<?= translate('Yes, delete it!') ?>',
            // red
            confirmButtonColor: '#d33',
            cancelButtonText: '<?= translate('No, cancel!') ?>',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.replace('customer-delete.php?id=' + id);
            }
        })
    }
</script>