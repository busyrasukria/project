<?php $title = "Cart"; ?>
<?php include "layout/header.php"; ?>
<?php
if (!isset($_SESSION['customer']['user_id'])) {
    set_flash_message(translate("Please login first"), 'danger');
    redirect('login.php');
}
$user_id = $_SESSION['customer']['user_id'];
$sql_cart = "SELECT * FROM `cart` JOIN `product` ON `cart`.`cart_product_id` = `product`.`product_id` WHERE `cart_user_id` = $user_id";
$result_cart = mysqli_query($conn, $sql_cart);
$total = 0;
?>
<section id="portfolio" class="portfolio">
    <div class="container aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Cart') ?></h2>
        </div>
        <div class="container">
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
                                            <th width="200"><?= translate('Quantity') ?></th>
                                            <th><?= translate('Price') ?></th>
                                            <th><?= translate('Total') ?></th>
                                            <th width="100"><?= translate('Action') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($result_cart as $cart) : ?>
                                            <tr id="row_<?= $cart['product_id'] ?>">
                                                <td class="product-info">
                                                    <div class="d-flex align-items-center row">
                                                        <div class="product-image mr-3 col-3">
                                                            <?php if (!file_exists('assets/img/product/' . $cart['product_image']) || $cart['product_image'] == null) : ?>
                                                                <img src="assets/img/product/no-image.png" class="img-fluid" alt="<?= $cart['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                            <?php else : ?>
                                                                <img src="assets/img/product/<?= $cart['product_image'] ?>" class="img-fluid" alt="<?= $cart['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="product-details col-9">
                                                            <h5 class="mb-1"><?= $cart['product_name'] ?></h5>
                                                            <p class="text-muted">Product ID: <?= $cart['product_id'] ?></p>
                                                            <p class="text-muted">Product Description: <?= nl2br($cart['product_description']) ?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <button type="button" class="btn btn-outline-danger" data-type="minus" data-field="quantity" onclick="updateCart(<?= $cart['product_id'] ?>, -1, <?= $cart['product_price'] ?>)">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                        </div>
                                                        <input type="number" name="quantity" value="<?= $cart['cart_quantity'] ?>" class="form-control text-center" id="quantity_<?= $cart['product_id'] ?>" readonly>
                                                        <div class="input-group-append">
                                                            <button type="button" class="btn btn-outline-success" data-type="plus" data-field="quantity" onclick="updateCart(<?= $cart['product_id'] ?>, 1, <?= $cart['product_price'] ?>)">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>RM <?= $cart['product_price'] ?></td>
                                                <td>RM <span id="total_<?= $cart['product_id'] ?>"><?= number_format($cart['product_price'] * $cart['cart_quantity'], 2) ?></span></td>
                                                <td>
                                                    <button type="button" class="btn btn-danger" onclick="updateCart(<?= $cart['product_id'] ?>, 0, <?= $cart['product_price'] ?>)">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php $total += $cart['product_price'] * $cart['cart_quantity']; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-right"><?= translate('Total') ?></td>
                                            <td colspan="2">RM <span id="total"><?= number_format($total, 2) ?></span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td colspan="2">
                                                <a href="checkout.php" class="btn btn-primary btn-sm float-end w-100">Checkout <i class="fas fa-arrow-right"></i></a>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "layout/footer.php"; ?>

<script>
    function updateCart(product_id, quantity, price) {
        $.ajax({
            url: "cart-update.php",
            type: "POST",
            data: {
                product_id,
                quantity
            },
            success: function(response) {
                if (quantity == 0) {
                    $("#row_" + product_id).remove();
                }
                var $quantityInput = $("#quantity_" + product_id);
                var qty = parseInt($quantityInput.val()) + parseInt(quantity);

                if (qty <= 0) {
                    $("#row_" + product_id).remove();
                }

                $quantityInput.val(qty);

                var total = (qty * price).toFixed(2);
                $("#total_" + product_id).html(total);
                $("#total").html(response.total);

                totalCart();
            }
        });
    }
</script>