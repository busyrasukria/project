<?php $title = "Membership"; ?>
<?php include_once "layout/header.php"; ?>
<?php
$sql_membership = "SELECT * FROM `membership` WHERE `membership_deleted_at` IS NULL";
$result_membership = $conn->query($sql_membership);
?>

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">
                List of Membership
            </h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Membership ID</th>
                        <th>Membership Name</th>
                        <th>Membership Discount</th>
                        <th>Total Membership</th>
                        <th>Membership Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result_membership as $row_membership) : ?>
                        <tr>
                            <td><?= $row_membership['membership_id'] ?></td>
                            <td>
                                <?php
                                if ($row_membership['membership_id'] == 1) {
                                    echo '<span class="badge bg-secondary">' . $row_membership['membership_name'] . '</span>';
                                } elseif ($row_membership['membership_id'] == 2) {
                                    echo '<span class="badge bg-info">' . $row_membership['membership_name'] . '</span>';
                                } elseif ($row_membership['membership_id'] == 3) {
                                    echo '<span class="badge bg-warning">' . $row_membership['membership_name'] . '</span>';
                                } else if ($row_membership['membership_id'] == 4) {
                                    echo '<span class="badge bg-success">' . $row_membership['membership_name'] . '</span>';
                                }
                                ?>
                            </td>
                            <td><?= $row_membership['membership_discount'] ?></td>
                            <td>
                                <?php
                                $membership_id = $row_membership['membership_id'];
                                $sql_total_membership = "SELECT COUNT(*) as total FROM `user_membership` WHERE `user_membership_membership_id` = '$membership_id' AND `user_membership_status` = '1'";
                                $result_total_membership = $conn->query($sql_total_membership);
                                $row_total_membership = $result_total_membership->fetch_assoc();
                                echo $row_total_membership['total'];
                                ?>
                            </td>
                            <td>
                                <?php if ($row_membership['membership_status'] == 1) : ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Inactive</span>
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