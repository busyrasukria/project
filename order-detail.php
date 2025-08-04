<?php $title = "Order Detail"; ?>
<?php include "layout/header.php"; ?>
<?php
if (!isset($_SESSION['customer']['user_id'])) {
    set_flash_message(translate("Please login first"), 'danger');
    redirect('login.php');
}
$user_id = $_SESSION['customer']['user_id'];

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $sql_order = "SELECT * FROM `order_details` 
                    JOIN `product` ON `order_details`.`order_detail_product_id` = `product`.`product_id` 
                    JOIN `orders` ON `order_details`.`order_detail_order_id` = `orders`.`order_id` 
                        WHERE `order_user_id` = '$user_id' AND `order_id` = '$order_id'";
    $result_order = mysqli_query($conn, $sql_order);
    $total = 0;
} else {
    set_flash_message(translate("No ID Found"), 'danger');
    redirect('order.php');
}

?>
<section id="portfolio" class="portfolio">
    <div class="container-fluid aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Order Detail') ?></h2>
        </div>
        <?= display_flash_message() ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= translate('Product') ?></th>
                                        <th><?= translate('Quantity') ?></th>
                                        <th><?= translate('Price') ?></th>
                                        <th><?= translate('Total') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result_order as $order) : ?>
                                        <tr id="row_<?= $order['product_id'] ?>">
                                            <td class="product-info">
                                                <div class="d-flex align-items-center row">
                                                    <div class="product-image mr-3 col-lg-3 col-12">
                                                        <!-- <img src="assets/img/product/<?= $order['product_image'] ?>" class="img-fluid" alt="<?= $order['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;"> -->
                                                    <?php if ($order['product_image'] != "" && file_exists('assets/img/product/' . $order['product_image'])) : ?>
                                                        <img src="assets/img/product/<?= $order['product_image'] ?>" class="img-fluid" alt="<?= $order['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                    <?php else : ?>
                                                        <img src="assets/img/product/no-image.png" class="img-fluid" alt="<?= $order['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    </div>
                                                    <div class="product-details col-lg-9 col-12">
                                                        <h5 class="mb-1"><?= $order['product_name'] ?></h5>
                                                        <p class="text-muted">Product ID: <?= $order['product_id'] ?></p>
                                                        <p class="text-muted">Product Description: <?= nl2br(htmlentities($order['product_description'])) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?= $order['order_detail_quantity'] ?>
                                            </td>
                                            <td class="text-center align-middle">RM <?= $order['product_price'] ?></td>
                                            <td class="text-center align-middle">RM <?= number_format($order['product_price'] * $order['order_detail_quantity'], 2) ?></td>
                                        </tr>
                                        <?php $total += $order['product_price'] * $order['order_detail_quantity']; ?>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-right"><?= translate('Total') ?></td>
                                        <td colspan="2">RM <span id="total"><?= number_format($total, 2) ?></span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<?php include "layout/footer.php"; ?>