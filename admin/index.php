<?php $title = "Dashboard"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_customer = "SELECT * FROM users WHERE user_role ='customer'";
$result_customer = mysqli_query($conn, $sql_customer);

$count_customer = mysqli_num_rows($result_customer);


$sql_product = "SELECT * FROM product WHERE product_deleted_at IS NULL";
$result_product = mysqli_query($conn, $sql_product);

$count_product = mysqli_num_rows($result_product);

$sql_category = "SELECT * FROM category WHERE category_deleted_at IS NULL";
$result_category = mysqli_query($conn, $sql_category);

$count_category = mysqli_num_rows($result_category);

$sql_order = "SELECT * FROM orders";
$result_order = mysqli_query($conn, $sql_order);

// Total Sales
$total_sales = 0;
while ($row = mysqli_fetch_assoc($result_order)) {
    if ($row['order_payment_status'] == 'Paid') {
        $total_sales += $row['order_payment_grand_total'];
    }
}

$count_order = mysqli_num_rows($result_order);

// CREATE TABLE IF NOT EXISTS  `orders` (
//     `order_id` int(11) NOT NULL AUTO_INCREMENT,
//     `order_user_id` int(11) NOT NULL,
//     `order_payment_method` varchar(255) NOT NULL,
//     `order_service_method` varchar(255) NOT NULL,
//     `order_latitude` varchar(255) NULL,
//     `order_longitude` varchar(255) NULL,
//     `order_payment_name` varchar(255) NULL,
//     `order_payment_date` date NULL,
//     `order_payment_time` time NULL,
//     `order_payment_amount` float(10, 2) NOT NULL,
//     `order_payment_user_membership_id` int(11) NULL,
//     `order_payment_discount` float(10, 2) NOT NULL DEFAULT '0',
//     `order_payment_grand_total` float(10, 2) NOT NULL DEFAULT '0',
//     `order_payment_note` text NULL,
//     `order_payment_receipt` varchar(255) NULL,
//     `order_status` enum(
//         'Pending',
//         'Processing',
//         'Completed',
//         'Cancelled'
//     ) NOT NULL DEFAULT 'Pending',
//     `order_payment_status` enum('Pending', 'Paid') NOT NULL DEFAULT 'Pending',
//     `order_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
//     `order_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
//     PRIMARY KEY (`order_id`),
//     FOREIGN KEY(`order_user_id`) REFERENCES `users`(`user_id`),
//     FOREIGN KEY(`order_payment_user_membership_id`) REFERENCES `user_membership`(`user_membership_id`)
// );

for ($i = 1; $i <= 12; $i++) {
    // $startDate = date("$year-$i-01 00:00:00");
    // $endDate = date("$year-$i-31 23:59:59");

    // get last day of month
    $startDate = date("$year-$i-01 00:00:00");
    $endDate = date("Y-m-t 23:59:59", strtotime($startDate));

    $sql = "SELECT  
                    SUM(`order_payment_amount`) as `order_payment_amount`, 
                    SUM(`order_payment_discount`) as `order_payment_discount`, 
                    SUM(`order_payment_grand_total`) as `order_payment_grand_total`
                        FROM `orders` WHERE 
                            `order_payment_status` = 'Paid' AND 
                            `order_created_at` BETWEEN '$startDate' AND '$endDate'";
    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);
    $sales[] = $row['order_payment_amount'];
    $discount[] = $row['order_payment_discount'];
    $grand_total[] = $row['order_payment_grand_total'];
    $month_name[] = date('F', strtotime("$year-$i-01"));

    // COUNT TOTAL ORDER BASE STATUS
    $sql = "SELECT * FROM orders WHERE order_payment_status = 'Paid' AND `order_created_at` BETWEEN '$startDate' AND '$endDate'";
    $result = mysqli_query($conn, $sql);

    $count_order_pending = 0;
    $count_order_processing = 0;
    $count_order_completed = 0;
    $count_order_cancelled = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['order_status'] == 'Pending') {
            $count_order_pending++;
        } elseif ($row['order_status'] == 'Processing') {
            $count_order_processing++;
        } elseif ($row['order_status'] == 'Completed') {
            $count_order_completed++;
        } elseif ($row['order_status'] == 'Cancelled') {
            $count_order_cancelled++;
        }
    }

    $count_order_pending_month[] = $count_order_pending;
    $count_order_processing_month[] = $count_order_processing;
    $count_order_completed_month[] = $count_order_completed;
    $count_order_cancelled_month[] = $count_order_cancelled;
}

?>
<style>
    .session-dashboard {
        height: 65vh;
    }
</style>
<div class="row session-dashboard">

    <!-- Customers Card -->
    <div class="col-xxl-4 col-xl-12">

        <div class="card info-card customers-card">

            <div class="card-body">
                <h5 class="card-title"><?= translate('Customer') ?></h5>

                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?= $count_customer ?></h6>
                    </div>
                </div>

            </div>
        </div>

    </div><!-- End Customers Card -->
    <!-- Orders Card -->
    <div class="col-xxl-4 col-xl-12">
        <div class="card info-card sales-card">
            <div class="card-body">
                <h5 class="card-title"><?= translate('Order') ?></h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?= $count_order ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- End Orders Card -->
    <!-- Products Card -->
    <div class="col-xxl-4 col-xl-12">
        <div class="card info-card products-card">
            <div class="card-body">
                <h5 class="card-title"><?= translate('Product') ?></h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-box"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?= $count_product ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- End Products Card -->

    <!-- Customers Card -->
    <div class="col-xxl-4 col-xl-12">

        <div class="card info-card categories-card">

            <div class="card-body">
                <h5 class="card-title"><?= translate('Category') ?></h5>

                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?= $count_category ?></h6>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="col-xxl-4 col-xl-12">

        <div class="card info-card categories-card">

            <div class="card-body">
                <h5 class="card-title"><?= translate('Total Sales') ?></h5>

                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-cash"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?= number_format($total_sales, 2) ?></h6>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- chart js sale -->
    <div class="col-xxl-6 col-xl-12 mb-5 pb-5">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate('Sales Year') ?> <?= $year ?>
                </h4>
            </div>
            <div class="card-body">
                <canvas id="chartYear"></canvas>
            </div>
        </div>
    </div>
    <!-- this month -->
    <div class="col-xxl-6 col-xl-12 mb-5 pb-5">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <?= translate('This Month Order') ?>
                </h4>
            </div>
            <div class="card-body">
                <canvas id="chartThisOrder"></canvas>
            </div>
        </div>
    </div>

</div>
<?php include "layout/footer.php"; ?>

<script>
    var ctx = document.getElementById('chartYear').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($month_name) ?>,
            datasets: [
            //     {
            //     label: 'Sales',
            //     data: <?= json_encode($sales) ?>,
            //     backgroundColor: 'rgba(54, 162, 235, 0.2)',
            //     borderColor: 'rgba(54, 162, 235, 1)',
            //     borderWidth: 1
            // }, 
            {
                label: 'Discount',
                data: <?= json_encode($discount) ?>,
                backgroundColor: 'rgba(255, 193, 7, 0.2)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }, {
                label: 'Grand Total',
                data: <?= json_encode($grand_total) ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script>
    var ctx = document.getElementById('chartThisOrder').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($month_name) ?>,
            datasets: [{
                label: 'Pending',
                data: <?= json_encode($count_order_pending_month) ?>,
                backgroundColor: 'rgba(255, 165, 0, 0.2)', // Orange for Pending
                borderColor: 'rgba(255, 165, 0, 1)', // Orange
                borderWidth: 1
            }, {
                label: 'Processing',
                data: <?= json_encode($count_order_processing_month) ?>,
                backgroundColor: 'rgba(0, 123, 255, 0.2)', // Blue for Processing
                borderColor: 'rgba(0, 123, 255, 1)', // Blue
                borderWidth: 1
            }, {
                label: 'Completed',
                data: <?= json_encode($count_order_completed_month) ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.2)', // Green for Completed
                borderColor: 'rgba(40, 167, 69, 1)', // Green
                borderWidth: 1
            }, {
                label: 'Cancelled',
                data: <?= json_encode($count_order_cancelled_month) ?>,
                backgroundColor: 'rgba(220, 53, 69, 0.2)', // Red for Cancelled
                borderColor: 'rgba(220, 53, 69, 1)', // Red
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>