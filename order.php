<?php $title = "Cart"; ?>
<?php include "layout/header.php"; ?>
<?php
if (!isset($_SESSION['customer']['user_id'])) {
    set_flash_message(translate("Please login first"), 'danger');
    redirect('login.php');
}
$user_id = $_SESSION['customer']['user_id'];
$sql_order = "SELECT * FROM `orders` WHERE `order_user_id` = $user_id";
$result_order = mysqli_query($conn, $sql_order);
?>
<section id="portfolio" class="portfolio">
    <div class="container-fluid aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Checkout') ?></h2>
        </div>
        <?= display_flash_message() ?>
        <div class="row">
            <div class="col-12 ">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th><?= translate('Payment Method') ?></th>
                                        <th class="d-none"><?= translate('Service Method') ?></th>
                                        <th><?= translate('Order Status') ?></th>
                                        <th><?= translate('Payment Status') ?></th>
                                        <th><?= translate('Order Date') ?></th>
                                        <th><?= translate('Total') ?></th>
                                        <th>Discount</th>
                                        <th>Grand Total</th>
                                        <th><?= translate('Action') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($result_order as $order) : ?>
                                        <tr id="row_<?= $order['order_id'] ?>">
                                            <td><?= $i++ ?></td>
                                            <td><?= $order['order_payment_method'] ?></td>
                                            <td class='d-none'>
                                                <?= $order['order_service_method'] ?>
                                                <?php if ($order['order_service_method'] == 'Delivery') : ?>
                                                    <!-- google map -->
                                                    <button onclick="getLocation('<?= $order['order_latitude'] ?>','<?= $order['order_longitude'] ?>')" class="btn btn-sm btn-primary"><i class="fas fa-map-marker-alt"></i></button>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($order['order_status'] == 'Pending') : ?>
                                                    <span class="badge badge-warning"><?= translate($order['order_status']) ?></span>
                                                <?php elseif ($order['order_status'] == 'Processing') : ?>
                                                    <span class="badge badge-primary"><?= translate($order['order_status']) ?></span>
                                                <?php elseif ($order['order_status'] == 'Completed') : ?>
                                                    <span class="badge badge-success"><?= translate($order['order_status']) ?></span>
                                                <?php elseif ($order['order_status'] == 'Cancelled') : ?>
                                                    <span class="badge badge-danger"><?= translate($order['order_status']) ?></span>
                                                <?php endif; ?>
                                            <td>
                                                <?php if ($order['order_payment_status'] == 'Pending') : ?>
                                                    <span class="badge badge-warning"><?= translate($order['order_payment_status']) ?></span>
                                                <?php elseif ($order['order_payment_status'] == 'Paid') : ?>
                                                    <span class="badge badge-success"><?= translate($order['order_payment_status']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('d M Y H:i', strtotime($order['order_created_at'])) ?></td>
                                            <td>RM <?= number_format($order['order_payment_amount'], 2) ?></td>
                                            <td>RM <?= number_format($order['order_payment_discount'], 2) ?></td>
                                            <td>RM <?= number_format($order['order_payment_grand_total'], 2) ?></td>
                                            <td class="text-center">
                                                <a href="order-detail.php?id=<?= $order['order_id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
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
    function getLocation(latitude, longitude) {
        // https://www.google.com/maps?q=' + latitude + ',' + longitude;
        window.open('https://www.google.com/maps?q=' + latitude + ',' + longitude, '_blank');
    }
</script>