<?php $title = "Membership"; ?>
<?php include_once "layout/header.php"; ?>
<?php
if (!isset($_GET['id'])) {
    set_flash_message(translate("No ID Found"), 'danger');
    redirect('membership.php');
}
$customer_id = $_GET['id'];
$sql_user_membership = "SELECT * FROM `user_membership`
                                    JOIN `membership` ON `user_membership`.`user_membership_membership_id` = `membership`.`membership_id` 
                                    WHERE `user_membership_user_id` = '$customer_id'";



if (isset($_GET['delete'])) {
    $user_membership_id = $_GET['delete'];
    $sql_delete = "DELETE FROM `user_membership` WHERE `user_membership_id` = '$user_membership_id'";
    if (mysqli_query($conn, $sql_delete)) {
        set_flash_message(translate("Membership has been canceled"), 'success');
        redirect('membership.php?id=' . $customer_id);
    } else {
        set_flash_message(translate("Failed to cancel membership"), 'danger');
        redirect('membership.php?id=' . $customer_id);
    }
}

if (isset($_GET['approve'])) {
    $user_membership_id = $_GET['approve'];
    $startdate = date('Y-m-d H:i:s');
    $enddate = date('Y-m-d H:i:s', strtotime('+1 month', strtotime($startdate)));

    // all set to inactive
    $sql_inactive = "UPDATE `user_membership` SET `user_membership_status` = '0' WHERE `user_membership_user_id` = '$customer_id' AND `user_membership_status` = '1'";
    mysqli_query($conn, $sql_inactive);

    $sql_approve = "UPDATE `user_membership` 
                        SET `user_membership_status` = '1' , `user_membership_start_date` = '$startdate', `user_membership_end_date` = '$enddate' 
                        WHERE `user_membership_id` = '$user_membership_id' AND `user_membership_status` = '2'";
    if (mysqli_query($conn, $sql_approve)) {

        // check if membership id is 1 update user_membership_start_date and user_membership_end_date to null
        $sql_membership = "SELECT * FROM `user_membership` WHERE `user_membership_id` = '$user_membership_id' AND `user_membership_status` = '1'";
        $result_membership = mysqli_query($conn, $sql_membership);

        if (mysqli_num_rows($result_membership) > 0) {
            $row_membership = mysqli_fetch_assoc($result_membership);
            if ($row_membership['user_membership_membership_id'] == 1) {
                $sql_update = "UPDATE `user_membership` SET `user_membership_start_date` = NULL, `user_membership_end_date` = NULL WHERE `user_membership_user_id` = '$customer_id' AND `user_membership_membership_id` = '1'";
                mysqli_query($conn, $sql_update);
            }
        }

        set_flash_message(translate("Membership has been approved"), 'success');
        redirect('membership.php?id=' . $customer_id);
    } else {
        set_flash_message(translate("Failed to approve membership"), 'danger');
        redirect('membership.php?id=' . $customer_id);
    }
}

?>

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">
                Membership History
            </h4>
        </div>
        <div class="card-body">
            <?= display_flash_message() ?>
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Membership</th>
                        <th>Discount</th>
                        <th>Start-End Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php $result_user_membership = mysqli_query($conn, $sql_user_membership); ?>
                    <?php foreach ($result_user_membership as $membership) : ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $membership['membership_name'] ?></td>
                            <td><?= $membership['membership_discount'] ?>%</td>
                            <td>
                                <?php if ($membership['user_membership_start_date'] != null && $membership['user_membership_end_date'] != null) : ?>
                                    <?= date('d M Y', strtotime($membership['user_membership_start_date'])) ?> - <?= date('d M Y', strtotime($membership['user_membership_end_date'])) ?>
                                <?php else : ?>
                                    <span class="badge bg-warning text-dark">Lifetime</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($membership['user_membership_status'] == 2) : ?>
                                    <span class="badge bg-warning text-dark"><?= translate('Pending Approval') ?></span>
                                <?php elseif ($membership['user_membership_status'] == 0) : ?>
                                    <span class="badge bg-danger"><?= translate('Inactive') ?></span>
                                <?php else : ?>
                                    <span class="badge bg-success"><?= translate('Active') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($membership['user_membership_status'] == 2) : ?>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="cancel_membership(<?php echo $customer_id . ',' . $membership['user_membership_id'] ?>)">
                                        <?= translate('Cancel') ?>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning text-dark" onclick="approve_membership(<?php echo $customer_id . ',' . $membership['user_membership_id'] ?>)">
                                        <?= translate('Approve') ?>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include_once "layout/footer.php"; ?>

<script>
    function cancel_membership(customer_id, id) {
        // yes cancel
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
                window.location.href = "membership.php?id=" + customer_id + "&delete=" + id;
            }
        })

    }

    function approve_membership(customer_id, id) {
        // use sweetalert2
        swal.fire({
            title: "Are you sure?",
            text: "Once approved, this membership will be activated!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willApprove) => {
            if (willApprove) {
                window.location.href = "membership.php?id=" + customer_id + "&approve=" + id;
            }
        });
    }
</script>