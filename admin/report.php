<?php $title =  "Report"; ?>
<?php include "layout/header.php"; ?>

<?php

$total_customer = [];
$total_order = [];
$total_sales = [];

for ($i = 1; $i <= 12; $i++) {
    $sql = "SELECT COUNT(*) AS total_customer FROM users WHERE MONTH(user_created_at) = $i AND user_role = 'customer'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $total_customer[] = $row['total_customer'];

    $sql = "SELECT COUNT(*) AS total_order FROM orders WHERE MONTH(order_created_at) = $i";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $total_order[] = $row['total_order'];

    $sql = "SELECT SUM(order_payment_amount) AS total_sales FROM orders WHERE MONTH(order_created_at) = $i AND order_payment_status = 'Paid'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $total_sales[] = $row['total_sales'];
}

?>

<div class="row mb-5 pb-5">
    <div class="col-lg-12 mb-5 pb-5" id="printArea">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate($title) ?> <?= date('Y') ?>
                    <button type="button" id="pntBtn" class="btn btn-primary float-end" onclick="printDiv('printArea')"><?= translate('Print') ?></button>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><?= translate('Month') ?></th>
                                <th><?= translate('Total New Customer') ?></th>
                                <th><?= translate('Total Order') ?></th>
                                <th><?= translate('Total Sales (RM)') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 12; $i++) : ?>
                                <tr>
                                    <td><?= date('F', mktime(0, 0, 0, $i, 1)) ?></td>
                                    <td><?= $total_customer[$i - 1] ?></td>
                                    <td><?= $total_order[$i - 1] ?></td>
                                    <td><?= isset($total_sales[$i - 1]) ? $total_sales[$i - 1] : 0 ?></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>

<script>
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        // pntBtn
        document.getElementById('pntBtn').style.display = 'none';
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
    }
</script>