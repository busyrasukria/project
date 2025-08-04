<?php $title = "Order Add" ?>
<?php include "layout/header.php"; ?>
<?php
$sql_customer = "SELECT * FROM users WHERE user_role = 'customer'";
$result_customer = mysqli_query($conn, $sql_customer);
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12">
        <div class="card">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <h5 class="card-title"><?= translate('Customer Order') ?></h5>
                    <form name="orderForm" method="POST" action="orderProcessing.php">
                        <div class="row mb-3">
                            <label for="customer" class="col-sm-2 col-form-label"><?= translate('Customer') ?></label>
                            <div class="col-sm-10">
                                <select name="customer" class="form-control" id="customer">
                                    <option value=""><?= translate('-- Select Customer --') ?></option>
                                    <?php foreach ($result_customer as $customer) : ?>
                                        <option value="<?= $customer['user_id'] ?>" <?= isset($_POST['customer']) && $_POST['customer'] == $customer['user_id'] ? 'selected' : '' ?>><?= $customer['user_name'] ?> | <?= $customer['user_phone'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($error['customer'])) : ?>
                                    <span class="text-danger"><?= $error['customer'] ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="date" class="col-sm-2 col-form-label"><?= translate('Date') ?></label>
                            <div class="col-sm-2">
                                <input type="date" name="order_date" class="form-control" id="date">
                                <?php if (isset($error['order_date'])) : ?>
                                    <span class="text-danger"><?= $error['order_date'] ?></span>
                                <?php endif; ?>
                            </div>
                            <label for="order_status" class="col-sm-2 col-form-label"><?= translate('Order Status') ?></label>
                            <div class="col-sm-6">
                                <select name="order_status" class="form-control" id="order_status">
                                    <option value=""><?= translate('-- Select Order Status --') ?></option>
                                    <option value="pending" <?= isset($_POST['order_status']) && $_POST['order_status'] == 'pending' ? 'selected' : '' ?>><?= translate('Pending') ?></option>
                                    <option value="processing" <?= isset($_POST['order_status']) && $_POST['order_status'] == 'processing' ? 'selected' : '' ?>><?= translate('Processing') ?></option>
                                    <option value="completed" <?= isset($_POST['order_status']) && $_POST['order_status'] == 'completed' ? 'selected' : '' ?>><?= translate('Completed') ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="payment_status" class="col-sm-2 col-form-label"><?= translate('Payment Status') ?></label>
                            <div class="col-sm-4">
                                <select name="payment_status" class="form-control" id="payment_status">
                                    <option value=""><?= translate('-- Select Payment Status --') ?></option>
                                    <option value="1" <?= isset($_POST['payment_status']) && $_POST['payment_status'] == '1' ? 'selected' : '' ?>><?= translate('Paid') ?></option>
                                    <option value="2" <?= isset($_POST['payment_status']) && $_POST['payment_status'] == '2' ? 'selected' : '' ?>><?= translate('Unpaid') ?></option>
                                </select>
                            </div>
                            <label for="service_method" class="col-sm-2 col-form-label"><?= translate('Service Method') ?></label>
                            <div class="col-sm-4">
                                <select name="service_method" class="form-control" id="service_method">
                                    <option value=""><?= translate('-- Select Service Method --') ?></option>
                                    <option value="delivery" <?= isset($_POST['service_method']) && $_POST['service_method'] == 'delivery' ? 'selected' : '' ?>><?= translate('Delivery') ?></option>
                                    <option value="pickup" <?= isset($_POST['service_method']) && $_POST['service_method'] == 'pickup' ? 'selected' : '' ?>><?= translate('Pickup') ?></option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <h5 class="card-title"><?= translate('Details Order') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>

<script>
    // slect 2
    // customer
    $('#customer').select2({
        theme: 'bootstrap4'
    });
</script>