<?php
$title = "Membership";
include "layout/header.php";

// Check user login
if (!isset($_SESSION['customer']['user_id'])) {
    set_flash_message(translate("Please login first"), 'danger');
    redirect('login.php');
}

$customer_id = $_SESSION['customer']['user_id'];

// Fetch user data and verify role
$sql_user = "SELECT * FROM `users` WHERE `user_id` = ? AND `user_role` = 'customer'";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param('i', $customer_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows === 0) {
    set_flash_message(translate("Invalid user or not a customer"), 'danger');
    redirect('login.php');
}

$sql_user_membership = "SELECT * FROM `user_membership` 
                        JOIN `membership` ON `user_membership`.`user_membership_membership_id` = `membership`.`membership_id`
                        WHERE `user_membership`.`user_membership_user_id` = ?";

// AND um.membership_status = '1'
$stmt_membership = $conn->prepare($sql_user_membership);
$stmt_membership->bind_param('i', $customer_id);
$stmt_membership->execute();
$result_user_membership = $stmt_membership->get_result();
$active_memberships = $result_user_membership->fetch_all(MYSQLI_ASSOC);

// Fetch all active memberships
$sql_membership = "SELECT * FROM `membership` WHERE `membership_status` = '1'";
$result_membership = $conn->query($sql_membership);
?>

<section id="portfolio" class="portfolio">
    <div class="container aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Membership') ?></h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= translate('No.') ?></th>
                                        <th><?= translate('Membership') ?></th>
                                        <th><?= translate('Discount') ?></th>
                                        <th><?= translate('Action') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php while ($membership = $result_membership->fetch_assoc()) : ?>
                                        <tr id="row_<?= $membership['membership_id'] ?>">
                                            <td><?= $i++ ?></td>
                                            <td><?= $membership['membership_name'] ?></td>
                                            <td><?= $membership['membership_discount'] ?>%</td>
                                            <td>
                                                <!-- check if still pendnig -->
                                                <?php
                                                $currentDate = date('Y-m-d H:i:s');
                                                $user_membership_id = $membership['membership_id'];
                                                $sql_pending = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$customer_id' AND `user_membership_membership_id` = '$user_membership_id' AND `user_membership_status` = '2'";
                                                $result_pending = $conn->query($sql_pending);
                                                ?>
                                                <?php if ($result_pending->num_rows > 0) : ?>
                                                    <button class="btn btn-warning" onclick="pending()"><?= translate('Pending') ?></button>
                                                <?php else : ?>
                                                    <button class="btn btn-primary" onclick="request_membership(<?= $membership['membership_id'] ?>)"><?= translate('Request') ?></button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="portfolio" class="portfolio">
    <div class="container aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Membership History') ?></h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= translate('No.') ?></th>
                                        <th><?= translate('Membership') ?></th>
                                        <th><?= translate('Discount') ?></th>
                                        <th><?= translate('Start-End Date') ?></th>
                                        <th><?= translate('Status') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($active_memberships as $user_membership) : ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $user_membership['membership_name'] ?></td>
                                            <td><?= $user_membership['membership_discount'] ?>%</td>
                                            <td>
                                                <?php if ($user_membership['user_membership_start_date'] != null && $user_membership['user_membership_end_date'] != null) : ?>
                                                    <?= date('d M Y', strtotime($user_membership['user_membership_start_date'])) ?> - <?= date('d M Y', strtotime($user_membership['user_membership_end_date'])) ?>
                                                <?php elseif ($user_membership['user_membership_membership_id'] == 1) : ?>
                                                    <span class="badge bg-warning text-dark"><?= translate('Lifetime') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($user_membership['user_membership_status'] == 2) : ?>
                                                    <span class="badge bg-warning text-dark"><?= translate('Pending Approval') ?></span>
                                                <?php elseif ($user_membership['user_membership_status'] == 0) : ?>
                                                    <span class="badge bg-danger"><?= translate('Inactive') ?></span>
                                                <?php else : ?>
                                                    <span class="badge bg-success"><?= translate('Active') ?></span>
                                                <?php endif; ?>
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
    </div>
</section>

<?php include "layout/footer.php"; ?>

<script>
    function pending() {
        Swal.fire(
            '<?= translate('Membership request still pending') ?>',
            '<?= translate('Please wait for approval') ?>',
            'warning'
        );
    }

    function request_membership(membership_id) {
        Swal.fire({
            title: '<?= translate('Are you sure?') ?>',
            text: '<?= translate('You want to purchase this membership?') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<?= translate('Yes') ?>',
            cancelButtonText: '<?= translate('Cancel') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: 'membership_request.php',
                    data: {
                        membership_id: membership_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                '<?= translate('Success') ?>',
                                response.message,
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                '<?= translate('Error') ?>',
                                response.message,
                                'error'
                            );
                        }
                    }
                });
            }
        });
    }
</script>