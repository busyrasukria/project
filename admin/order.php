<?php $title = "Order" ?>
<?php include "layout/header.php"; ?>
<?php
$sql_order = "SELECT * FROM `orders`";
$result_order = mysqli_query($conn, $sql_order);
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate('Order List') ?>
                    <!-- <button type="button" class="btn btn-primary float-end" onclick="window.location.href='order-add.php'">
                        <?= translate('Add Order') ?>
                    </button> -->
                </h4>
            </div>
            <div class="card-body">
                <?= display_flash_message() ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="order-table">
                        <thead>
                            <tr>
                                <th scope="col"><?= translate('No.') ?></th>
                                <th scope="col"><?= translate('Payment Method') ?></th>
                                <th scope="col"><?= translate('Service Method') ?></th>
                                <th scope="col"><?= translate('Total') ?></th>
                                <th scope="col"><?= translate('Discount') ?></th>
                                <th scope="col"><?= translate('Grand Total') ?></th>
                                <th scope="col"><?= translate('Status Order') ?></th>
                                <th scope="col"><?= translate('Status Payment') ?></th>
                                <th scope="col"><?= translate('Date') ?></th>
                                <th scope="col" style="width: 10%;"><?= translate('Action') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($result_order as $order) : ?>
                                <tr id="row_<?= $order['order_id'] ?>">
                                    <td><?= $i++ ?></td>
                                    <td>
                                        <?php if ($order['order_payment_method'] == 'Cash on Delivery') : ?>
                                            <span class="badge badge-primary"><i class="fas fa-money-bill-wave"></i> <?= translate($order['order_payment_method']) ?></span>
                                        <?php elseif ($order['order_payment_method'] == 'Bank Transfer') : ?>
                                            <span class="badge badge-success"><i class="fas fa-university"></i> <?= translate($order['order_payment_method']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($order['order_service_method'] == 'Delivery') : ?>
                                            <span class="badge badge-primary"><i class="fas fa-motorcycle"></i> <?= translate($order['order_service_method']) ?></span>
                                        <?php elseif ($order['order_service_method'] == 'Pickup') : ?>
                                            <span class="badge badge-success"><i class="fas fa-store"></i> <?= translate($order['order_service_method']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">RM <?= $order['order_payment_amount'] ?></td>
                                    <td class="text-center align-middle">RM <?= $order['order_payment_discount'] ?></td>
                                    <td class="text-center align-middle">RM <?= $order['order_payment_grand_total'] ?></td>
                                    <td class="text-center align-middle">
                                        <?php if ($order['order_status'] == 'Pending') : ?>
                                            <span class="badge badge-warning"><?= translate($order['order_status']) ?></span>
                                        <?php elseif ($order['order_status'] == 'Processing') : ?>
                                            <span class="badge badge-primary"><?= translate($order['order_status']) ?></span>
                                        <?php elseif ($order['order_status'] == 'Completed') : ?>
                                            <span class="badge badge-success"><?= translate($order['order_status']) ?></span>
                                        <?php elseif ($order['order_status'] == 'Cancelled') : ?>
                                            <span class="badge badge-danger"><?= translate($order['order_status']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($order['order_payment_status'] == 'Pending') : ?>
                                            <span class="badge badge-warning"><?= translate($order['order_payment_status']) ?></span>
                                        <?php elseif ($order['order_payment_status'] == 'Paid') : ?>
                                            <span class="badge badge-success"><?= translate($order['order_payment_status']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($order['order_created_at'])) ?></td>
                                    <td>
                                        <a href="order-detail.php?id=<?= $order['order_id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- <button type="button" class="btn btn-sm btn-danger" onclick="confirm_delete(<?= $order['order_id'] ?>)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button> -->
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
        $('#order-table').DataTable({
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            // chnage privous and next button
            "language": {
                "url": "<?= translate('//cdn.datatables.net/plug-ins/1.10.24/i18n/English.json') ?>"
            },
        });
    });
</script>