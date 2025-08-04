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

if ($result_cart->num_rows == 0) {
    set_flash_message(translate('You have no items in your cart'), 'danger');
    redirect('cart.php');
}
?>
<section id="portfolio" class="portfolio">
    <div class="container-fluid aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Checkout') ?></h2>
        </div>
        <div class="row">
            <div class="col-12 col-md-7">
                <div class="card">
                    <div class="card-body">
                        <?= display_flash_message() ?>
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
                                    <?php foreach ($result_cart as $cart) : ?>
                                        <tr id="row_<?= $cart['product_id'] ?>">
                                            <td class="product-info">
                                                <div class="d-flex align-items-center row">
                                                    <div class="product-image mr-3 col-lg-3 col-12">
                                                        <?php if (!file_exists('assets/img/product/' . $cart['product_image']) || $cart['product_image'] == null) : ?>
                                                            <img src="assets/img/product/no-image.png" class="img-fluid" alt="<?= $cart['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                        <?php else : ?>
                                                            <img src="assets/img/product/<?= $cart['product_image'] ?>" class="img-fluid" alt="<?= $cart['product_name'] ?>" style="height: 100px; width: 100px; object-fit: cover;">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="product-details col-lg-9 col-12">
                                                        <h5 class="mb-1"><?= $cart['product_name'] ?></h5>
                                                        <p class="text-muted">Product ID: <?= $cart['product_id'] ?></p>
                                                        <p class="text-muted">Product Description: <?= $cart['product_description'] ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?= $cart['cart_quantity'] ?>
                                            </td>
                                            <td class="text-center align-middle">RM <?= $cart['product_price'] ?></td>
                                            <td class="text-center align-middle">RM <?= number_format($cart['product_price'] * $cart['cart_quantity'], 2) ?></td>
                                        </tr>
                                        <?php $total += $cart['product_price'] * $cart['cart_quantity']; ?>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-right"><?= translate('Total') ?></td>
                                        <td colspan="2">RM <span id="total"><?= number_format($total, 2) ?></span></td>
                                    </tr>
                                    <!-- CHECK Discount from membership -->
                                    <?php
                                    $sql_membership = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$user_id' AND `user_membership_status` = '1'";
                                    $result_membership = mysqli_query($conn, $sql_membership);
                                    if (mysqli_num_rows($result_membership) > 0) {
                                        $membership = mysqli_fetch_assoc($result_membership);
                                        $user_membership_id = $membership['user_membership_id'];
                                        // $membership_discount = $membership['membership_discount'];

                                        // check if membership table has discount
                                        $user_membership_membership_id = $membership['user_membership_membership_id'];
                                        $sql_membership_discount = "SELECT * FROM `membership` WHERE `membership_id` = '$user_membership_membership_id'";
                                        $result_membership_discount = mysqli_query($conn, $sql_membership_discount);
                                        if (mysqli_num_rows($result_membership_discount) > 0) {
                                            // $membership_discount = mysqli_fetch_assoc($result_membership_discount)['membership_discount'];
                                            // $membership_name = mysqli_fetch_assoc($result_membership_discount)['membership_name'];

                                            $membership = mysqli_fetch_assoc($result_membership_discount);
                                            $membership_discount = $membership['membership_discount'];
                                            $membership_name = $membership['membership_name'];
                                        } else {
                                            $membership_discount = 0;
                                        }
                                    } else {
                                        $membership_discount = 0;
                                    }

                                    $discount = $total * $membership_discount / 100;
                                    $total_after_discount = $total - $discount;
                                    ?>
                                    <tr>
                                        <td colspan="3" class="text-right"><?= translate('Discount') ?> (<?= $membership_discount ?>%) - <span class="badge bg-primary text-white"><?= $membership_name ?></span></td>
                                        <td colspan="2">RM <span id="discount"><?= number_format($discount, 2) ?></span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-right"><?= translate('Total After Discount') ?></td>
                                        <td colspan="2">RM <span id="total_after_discount"><?= number_format($total_after_discount, 2) ?></span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= translate('Payment Details') ?></h5>
                        <form id="payment-form" action="" method="post" enctype="multipart/form-data">

                            <div class="row">
                                <div class="form-group mb-3 col-lg-6 col-12">
                                    <label for="payment_method"><?= translate('Payment Method') ?></label>
                                    <select name="payment_method" id="payment_method" class="form-control">
                                        <option value="" selected>-- <?= translate('Select Payment Method') ?> --</option>
                                        <option value="Bank Transfer"><?= translate('Bank Transfer') ?></option>
                                        <option value="Cash on Delivery"><?= translate('Cash on Delivery') ?></option>
                                    </select>
                                </div>
                                <div class="form-group mb-3 col-lg-6 col-12 d-none">
                                    <label for="service_method"><?= translate('Service Method') ?></label>
                                    <select name="service_method" id="service_method" class="form-control">
                                        <option value="" selected>-- <?= translate('Select Service Method') ?> --</option>
                                        <!-- <option value="Delivery"><?= translate('Delivery') ?></option> -->
                                        <option selected value="Pickup"><?= translate('Pickup') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div id="bank_transfer">
                                <div class="form-group mb-3 row">
                                    <div class="col-lg-6 col-12 text-center">
                                        <img src="assets/img/bank.png" class="img-fluid" alt="bank" style="height: 100px;">
                                    </div>
                                    <p class="fw-bold"><?= translate('Please transfer the total amount to the bank account above. Your order will be processed once payment is received.') ?></p>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="name"><?= translate('Your account holder name') ?></label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="<?= translate('Example: Muhd Aiman Bin Mohd Nizam') ?>" value="">
                                </div>
                                <div class="row">
                                    <div class="form-group mb-3 col-lg-6 col-12">
                                        <label for="payment_date"><?= translate('Payment Date') ?></label>
                                        <input type="date" name="payment_date" id="payment_date" class="form-control">
                                    </div>
                                    <div class="form-group mb-3 col-lg-6 col-12">
                                        <label for="payment_time"><?= translate('Payment Time') ?></label>
                                        <input type="time" name="payment_time" id="payment_time" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group mb-3 col-lg-6 col-12">
                                        <label for="payment_amount"><?= translate('Payment Amount') ?></label>
                                        <input type="number" name="payment_amount" id="payment_amount" class="form-control" min="0.00" step="0.01">
                                    </div>
                                    <div class="form-group mb-3 col-lg-6 col-12">
                                        <label for="payment_receit"><?= translate('Payment Receit') ?></label>
                                        <input type="file" name="payment_receit" id="payment_receit" class="form-control" accept="image/*">
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="payment_receit"><?= translate('Payment Note') ?></label>
                                    <textarea name="payment_note" id="payment_note" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div id="cash_on_delivery">
                                <p class="fw-bold"><?= translate('Please have exact change ready for the amount indicated in your order.') ?></p>
                            </div>
                            <div id="delivery">
                                <div id="map" style="height: 400px; width: 100%;"></div>
                                <input type="hidden" name="latitude" id="latitude">
                                <input type="hidden" name="longitude" id="longitude">
                            </div>
                            <div id="pickup">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.567703344107!2d103.13307057498358!3d5.329911394648646!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31b7be7bd94b0677%3A0x25a596545e76af28!2sPoliteknik%20Kuala%20Terengganu!5e0!3m2!1sen!2smy!4v1700311422134!5m2!1sen!2smy" height="400" width="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="form-group mt-3">
                                <button type="button" class="btn btn-primary btn-block" onclick="placeOrder()"><?= translate('Place Order') ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "layout/footer.php"; ?>

<script>
    $(document).ready(function() {
        $('#bank_transfer').hide();
        $('#cash_on_delivery').hide();
        $('#payment_method').change(function() {
            if ($(this).val() == 'Bank Transfer') {
                $('#bank_transfer').show();
                $('#cash_on_delivery').hide();
            } else if ($(this).val() == 'Cash on Delivery') {
                $('#bank_transfer').hide();
                $('#cash_on_delivery').show();
            } else {
                $('#bank_transfer').hide();
                $('#cash_on_delivery').hide();
            }
        });

        $('#delivery').hide();
        $('#pickup').hide();
        $('#service_method').change(function() {
            if ($(this).val() == 'Delivery') {
                $('#delivery').show();
                $('#pickup').hide();
            } else if ($(this).val() == 'Pickup') {
                $('#delivery').hide();
                $('#pickup').show();
            } else {
                $('#delivery').hide();
                $('#pickup').hide();
            }
        });
    });

    function placeOrder() {
        const payment_method = $('#payment_method').val();

        if (payment_method == '') {
            $('#payment_method').focus();
            $('#payment_method').addClass('is-invalid');
            return false;
        } else if (payment_method == 'Bank Transfer') {
            var serviceMethod = handleServiceMethod();

            if (serviceMethod == false) {
                return false;
            }

            $('#payment_method').removeClass('is-invalid');
            const name = $('#name').val();
            const payment_date = $('#payment_date').val();
            const payment_time = $('#payment_time').val();
            const payment_amount = $('#payment_amount').val();
            const payment_receit = $('#payment_receit').val();
            $('#name').removeClass('is-invalid');
            $('#payment_date').removeClass('is-invalid');
            $('#payment_time').removeClass('is-invalid');
            $('#payment_amount').removeClass('is-invalid');
            $('#payment_receit').removeClass('is-invalid');

            if (name == '') {
                $('#name').focus();
                $('#name').addClass('is-invalid');
                return false;
            } else {
                $('#name').removeClass('is-invalid');
            }

            if (payment_date == '') {
                $('#payment_date').focus();
                $('#payment_date').addClass('is-invalid');
                return false;
            } else {
                $('#payment_date').removeClass('is-invalid');
            }

            if (payment_time == '') {
                $('#payment_time').focus();
                $('#payment_time').addClass('is-invalid');
                return false;
            } else {
                $('#payment_time').removeClass('is-invalid');
            }

            if (payment_amount == '') {
                $('#payment_amount').focus();
                $('#payment_amount').addClass('is-invalid');
                return false;
            } else {
                $('#payment_amount').removeClass('is-invalid');
            }
            if (payment_receit == '') {
                $('#payment_receit').focus();
                $('#payment_receit').addClass('is-invalid');
                return false;
            } else {
                $('#payment_receit').removeClass('is-invalid');
            }

            const file = $('#payment_receit')[0].files[0];
            const fileType = file["type"];
            const validImageTypes = ["image/jpeg", "image/png", "image/jpg"];
            if ($.inArray(fileType, validImageTypes) < 0) {
                // sweetalert2
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please select jpg, png or jpeg file!',
                })
                return false;
            }

            const fileSize = file["size"]; //2mb 
            if (fileSize > 2000000) {
                // sweetalert2
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Your payment receit is too big!',
                })
                return false;
            }

        } else if (payment_method == 'Cash on Delivery') {
            var serviceMethod = handleServiceMethod();

            if (serviceMethod == false) {
                return false;
            }
            $('#payment_method').removeClass('is-invalid');
        }

        $('#payment-form').submit();
    }

    function handleServiceMethod() {
        const service_method = $('#service_method').val();
        if (service_method == '') {
            $('#service_method').focus();
            $('#service_method').addClass('is-invalid');
            return false;
        } else if (service_method == 'Delivery') {
            $('#service_method').removeClass('is-invalid');
            const latitude = $('#latitude').val();
            const longitude = $('#longitude').val();

        } else if (service_method == 'Pickup') {
            $('#service_method').removeClass('is-invalid');
        }
    }

    $('#payment_method').change(function() {
        if ($(this).val() == 'Bank Transfer' || $(this).val() == 'Cash on Delivery') {
            $('#payment_method').removeClass('is-invalid');
        }
    });

    $('#service_method').change(function() {
        if ($(this).val() == 'Delivery' || $(this).val() == 'Pickup') {
            $('#service_method').removeClass('is-invalid');
        }
    });
</script>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'];
    $service_method = $_POST['service_method'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $payment_name = $_POST['name'];
    $payment_date = $_POST['payment_date'];
    $payment_time = $_POST['payment_time'];

    $payment_amount = $_POST['payment_amount'];
    $payment_note = $_POST['payment_note'];
    $payment_receit = $_FILES['payment_receit']['name'];
    $payment_receit_tmp = $_FILES['payment_receit']['tmp_name'];
    $payment_receit_size = $_FILES['payment_receit']['size'];
    $payment_receit_error = $_FILES['payment_receit']['error'];
    $payment_receit_type = $_FILES['payment_receit']['type'];
    $payment_receit_ext = explode('.', $payment_receit);
    $payment_receit_actual_ext = strtolower(end($payment_receit_ext));
    $allowed = array('jpg', 'jpeg', 'png');

    if ($payment_method == 'Bank Transfer') {
        if (empty($payment_receit)) {
            set_flash_message(translate('Please select payment receit'), 'danger');
            redirect('checkout.php');
        } else {
            if (in_array($payment_receit_actual_ext, $allowed)) {
                if ($payment_receit_error === 0) {
                    if ($payment_receit_size < 1000000) {
                        $payment_receit_new_name = uniqid('', true) . "." . $payment_receit_actual_ext;
                        $payment_receit_destination = 'assets/img/payment/' . $payment_receit_new_name;
                        move_uploaded_file($payment_receit_tmp, $payment_receit_destination);
                    } else {
                        set_flash_message(translate('Your payment receit is too big'), 'danger');
                        redirect('checkout.php');
                    }
                } else {
                    set_flash_message(translate('There was an error uploading your payment receit'), 'danger');
                    redirect('checkout.php');
                }
            } else {
                set_flash_message(translate('You cannot upload files of this type'), 'danger');
                redirect('checkout.php');
            }
        }
    }

    if ($service_method == 'Delivery') {
        if (empty($latitude)) {
            set_flash_message(translate('Please select your location'), 'danger');
            redirect('checkout.php');
        } else if (empty($longitude)) {
            set_flash_message(translate('Please select your location'), 'danger');
            redirect('checkout.php');
        }
    }

    if ($payment_method == 'Bank Transfer') {
        $order_status = 'Processing';
        if ($service_method == 'Delivery') {
            $sql = "INSERT INTO `orders` (`order_user_id`, `order_payment_method`, `order_service_method`, `order_latitude`, `order_longitude`, `order_payment_name`, `order_payment_date`, `order_payment_time`, `order_payment_amount`, `order_payment_note`, `order_payment_receipt`, `order_status`) VALUES ('$user_id', '$payment_method', '$service_method', '$latitude', '$longitude', '$payment_name', '$payment_date', '$payment_time', '$payment_amount', '$payment_note', '$payment_receit_new_name', '$order_status')";
        } else if ($service_method == 'Pickup') {
            $sql = "INSERT INTO `orders` (
                                            `order_user_id`, `order_payment_method`, `order_service_method`, `order_payment_name`, `order_payment_date`, `order_payment_time`, `order_payment_amount`, `order_payment_note`, `order_payment_receipt`, `order_status`)
                                            VALUES ('$user_id', '$payment_method', '$service_method', '$payment_name', '$payment_date', '$payment_time', '$payment_amount', '$payment_note', '$payment_receit_new_name', '$order_status')";
        }
    } else if ($payment_method == 'Cash on Delivery') {
        $order_status = 'Pending';
        // $sql = "INSERT INTO `orders` (`order_user_id`, `order_payment_method`, `order_service_method`, `order_status`, `order_payment_amount`) VALUES ('$user_id', '$payment_method', '$service_method', '$order_status', '$total')";
        if ($service_method == 'Delivery') {
            $sql = "INSERT INTO `orders` (`order_user_id`, `order_payment_method`, `order_service_method`, `order_latitude`, `order_longitude`, `order_payment_amount`, `order_status`) VALUES ('$user_id', '$payment_method', '$service_method', '$latitude', '$longitude', '$total', '$order_status')";
        } else if ($service_method == 'Pickup') {
            $sql = "INSERT INTO `orders` (`order_user_id`, `order_payment_method`, `order_service_method`, `order_payment_amount`, `order_status`) VALUES ('$user_id', '$payment_method', '$service_method', '$total', '$order_status')";
        }
    }

    $result_order = mysqli_query($conn, $sql);
    if ($result_order === TRUE) {
        $order_id = $conn->insert_id;

        // update
        $sql_udpate_order = "UPDATE `orders` SET `order_payment_user_membership_id` = '$user_membership_id', `order_payment_discount` = '$discount', `order_payment_grand_total` = '$total_after_discount' WHERE `order_id` = $order_id";
        $result_udpate_order = mysqli_query($conn, $sql_udpate_order);

        foreach ($result_cart as $cart) {
            $product_id = $cart['product_id'];
            $product_price = $cart['product_price'];
            $cart_quantity = $cart['cart_quantity'];
            $sql_order_detail = "INSERT INTO `order_details` (`order_detail_order_id`, `order_detail_product_id`, `order_detail_price`, `order_detail_quantity`) VALUES ('$order_id', '$product_id', '$product_price', '$cart_quantity')";
            $result_order_detail = mysqli_query($conn, $sql_order_detail);

            $sql_product = "SELECT * FROM `product` WHERE `product_id` = $product_id";
            $result_product = mysqli_query($conn, $sql_product);
            $product = mysqli_fetch_assoc($result_product);

            $product_quantity = $product['product_quantity'] - $cart_quantity;
            $sql_product_update = "UPDATE `product` SET `product_quantity` = '$product_quantity' WHERE `product_id` = $product_id";
            $result_product_update = mysqli_query($conn, $sql_product_update);

            $sql_product_stock = "INSERT INTO `product_stock` (`product_stock_product_id`, `product_stock_quantity`, `product_stock_description`) 
            VALUES ('$product_id', '-$cart_quantity', 'Order ID: $order_id')";
            $result_product_stock = mysqli_query($conn, $sql_product_stock);

            if ($result_order_detail === TRUE) {
                $sql_cart_delete = "DELETE FROM `cart` WHERE `cart_user_id` = $user_id";
                $result_cart_delete = mysqli_query($conn, $sql_cart_delete);
                if ($result_cart_delete === TRUE) {
                    set_flash_message(translate('Order placed successfully'), 'success');
                } else {
                    set_flash_message(translate('Failed to delete cart: ') . $conn->error, 'danger');
                }
            } else {
                set_flash_message(translate('Failed to insert order detail: ') . $conn->error, 'danger');
            }
        }
        redirect('order.php');
    } else {
        set_flash_message(translate('Failed to insert order: ') . $conn->error, 'danger');
        redirect('checkout.php');
    }
}
