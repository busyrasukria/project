<?php $title = "Order Detail"; ?>
<?php include "layout/header.php"; ?>
<?php
if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $sql_order = "SELECT * FROM `orders` JOIN `users` ON `orders`.`order_user_id` = `users`.`user_id` JOIN `states` ON `users`.`user_state_id` = `states`.`state_id` WHERE `order_id` = $order_id";
    $result_order = mysqli_query($conn, $sql_order);


    $sql_order_detail = "SELECT * FROM `order_details` JOIN `product` ON `order_details`.`order_detail_product_id` = `product`.`product_id` WHERE `order_detail_order_id` = $order_id";
    $result_order_detail = mysqli_query($conn, $sql_order_detail);

    if (mysqli_num_rows($result_order) > 0) {
        $order = mysqli_fetch_assoc($result_order);
    } else {
        set_flash_message(translate("No ID Found"), 'danger');
        redirect('order.php');
    }
} else {
    set_flash_message(translate("No ID Found"), 'danger');
    redirect('order.php');
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $order_status = $_POST['order_status'];
    $order_payment_status = $_POST['order_payment_status'];

    $errors = [];

    if ($order_status == "") {
        $errors['order_status'] = translate("Order status is required");
    } else if (!in_array($order_status, ['Pending', 'Processing', 'Completed', 'Cancelled'])) {
        $errors['order_status'] = translate("Order status is invalid");
    } else {
        $order_status = mysqli_real_escape_string($conn, $order_status);
    }

    if ($order_payment_status == "") {
        $errors['order_payment_status'] = translate("Payment status is required");
    } else if (!in_array($order_payment_status, ['Pending', 'Paid'])) {
        $errors['order_payment_status'] = translate("Payment status is invalid");
    } else {
        $order_payment_status = mysqli_real_escape_string($conn, $order_payment_status);
    }

    if (count($errors) == 0) {
        $sql = "UPDATE `orders` SET `order_status` = '$order_status', `order_payment_status` = '$order_payment_status' WHERE `order_id` = $order_id";
        $result = mysqli_query($conn, $sql);
        if ($result === TRUE) {
            set_flash_message(translate("Order updated successfully"), 'success');
            redirect('order.php');
        } else {
            set_flash_message(translate("Failed to update order: ") . $conn->error, 'danger');
            redirect('order.php');
        }
    }
}
?>
<div class="row">
    <div class="col-12">
        <form action="" method="post">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <?= translate('Customer Detail') ?>
                        <button class="btn btn-sm btn-success float-end" type="submit">
                            <i class="fas fa-save"></i> <?= translate('Save') ?>
                        </button>
                    </h4>
                </div>
                <div class="card-body">
                    <?= display_flash_message() ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <td class="font-weight-bold">Name</td>
                                <td><?= $order['user_name'] ?></td>
                                <td class="font-weight-bold">Order ID</td>
                                <td><?= $order['order_id'] ?></td>
                                <td class="font-weight-bold">Service Method</td>
                                <td>
                                    <?php if ($order['order_service_method'] == 'Delivery') : ?>
                                        <span class="badge badge-primary"><?= translate($order['order_service_method']) ?></span>
                                        <button onclick="getLocation('<?= $order['order_latitude'] ?>','<?= $order['order_longitude'] ?>')" class="btn btn-sm btn-primary"><i class="fas fa-map-marker-alt"></i></button>
                                    <?php else : ?>
                                        <span class="badge badge-success"><?= translate($order['order_service_method']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Email</td>
                                <td><?= $order['user_email'] ?></td>
                                <td class="font-weight-bold">Order Date</td>
                                <td><?= date('d M Y h:i A', strtotime($order['order_created_at'])) ?></td>
                                <td class="font-weight-bold">Payment Method</td>
                                <td>
                                    <?php if ($order['order_payment_method'] == 'Cash on Delivery') : ?>
                                        <span class="badge badge-primary"><?= translate($order['order_payment_method']) ?></span>
                                    <?php else : ?>
                                        <span class="badge badge-success"><?= translate($order['order_payment_method']) ?></span>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#paymentReceiptModal">
                                            <i class="fas fa-receipt"></i>
                                        </button>
                                        <!-- Modal -->
                                        <div class="modal fade" id="paymentReceiptModal" tabindex="-1" aria-labelledby="paymentReceiptModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="paymentReceiptModalLabel"><?= translate('Payment Receipt') ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- <img src="../assets/img/payment/<?= $order['order_payment_receipt'] ?>" class="img-fluid" alt="<?= $order['order_payment_name'] ?>"> -->
                                                        <?php if ($order['order_payment_receipt'] != null && file_exists('../assets/img/payment/' . $order['order_payment_receipt'])) : ?>
                                                            <img src="../assets/img/payment/<?= $order['order_payment_receipt'] ?>" class="img-fluid" alt="<?= $order['order_payment_name'] ?>">
                                                        <?php else : ?>
                                                            <span class="text-danger"><?= translate('No payment receipt') ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= translate('Close') ?></button>
                                                        <button type="button" class="btn btn-primary"><?= translate('Save') ?></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Phone</td>
                                <td><?= $order['user_phone'] ?></td>
                                <td class="font-weight-bold">Order Status</td>
                                <td>
                                    <select name="order_status" class="form-control" id="order_status">
                                        <option value=""><?= translate('-- Select Order Status --') ?></option>
                                        <option value="Pending" <?= $order['order_status'] == 'Pending' ? 'selected' : '' ?>><?= translate('Pending') ?></option>
                                        <option value="Processing" <?= $order['order_status'] == 'Processing' ? 'selected' : '' ?>><?= translate('Processing') ?></option>
                                        <option value="Completed" <?= $order['order_status'] == 'Completed' ? 'selected' : '' ?>><?= translate('Completed') ?></option>
                                        <option value="Cancelled" <?= $order['order_status'] == 'Cancelled' ? 'selected' : '' ?>><?= translate('Cancelled') ?></option>
                                    </select>
                                    <?php if (isset($errors['order_status'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['order_status'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-weight-bold">Payment Status</td>
                                <td>
                                    <select name="order_payment_status" class="form-control" id="order_payment_status">
                                        <option value=""><?= translate('-- Select Payment Status --') ?></option>
                                        <option value="Pending" <?= $order['order_payment_status'] == 'Pending' ? 'selected' : '' ?>><?= translate('Pending') ?></option>
                                        <option value="Paid" <?= $order['order_payment_status'] == 'Completed' ? 'selected' : '' ?>><?= translate('Paid') ?></option>
                                    </select>
                                    <?php if (isset($errors['order_payment_status'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['order_payment_status'] ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <!-- payment amount, discornt, grant total -->
                                <td class="font-weight-bold">Payment Amount</td>
                                <td>RM <?= $order['order_payment_amount'] ?></td>
                                <td class="font-weight-bold">Discount</td>
                                <td>RM <?= $order['order_payment_discount'] ?></td>
                                <td class="font-weight-bold">Grand Total</td>
                                <td>RM <?= $order['order_payment_grand_total'] ?></td>
                            </tr>
                        </table>
                        <!-- alert seller payamount amount amount not same with gran total -->
                        <?php if ($order['order_payment_amount'] != $order['order_payment_grand_total']) : ?>
                            <div class="alert alert-danger" role="alert">
                                Payment amount not same with grand total.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate('Order Detail') ?>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><?= translate('No.') ?></th>
                                <th><?= translate('Product Name') ?></th>
                                <th><?= translate('Product Price') ?></th>
                                <th><?= translate('Quantity') ?></th>
                                <th><?= translate('Subtotal') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php $total = 0; ?>
                            <?php foreach ($result_order_detail as $order_detail) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $order_detail['product_name'] ?></td>
                                    <td>RM <?= $order_detail['product_price'] ?></td>
                                    <td><?= $order_detail['order_detail_quantity'] ?></td>
                                    <td>RM <?= $order_detail['product_price'] * $order_detail['order_detail_quantity'] ?></td>
                                </tr>
                                <?php $total += $order_detail['product_price'] * $order_detail['order_detail_quantity']; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end">Total</td>
                                <td>RM <?= $total ?></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">Discount</td>
                                <td>RM <?= $order['order_payment_discount'] ?></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">Grand Total</td>
                                <td>RM <?= $order['order_payment_grand_total'] ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
<script>
    function getLocation(latitude, longitude) {
        window.open('https://www.google.com/maps?q=' + latitude + ',' + longitude, '_blank');
    }
</script>