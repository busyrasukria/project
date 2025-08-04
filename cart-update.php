<?php
require_once "config/db.php";
header('Content-Type: application/json');
$msg = "";
$status = "";
if (!isset($_SESSION['customer'])) {

    $msg = translate('Please login first');
    $status = "error";

    $response = [
        'msg' => $msg,
        'status' => $status,
    ];
} elseif ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_id = $_SESSION['customer']['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // check if user already added this product to cart
    $sql = "SELECT * FROM `cart` WHERE `cart_user_id` = $user_id AND `cart_product_id` = $product_id";
    $result = mysqli_query($conn, $sql);

    // if quantity is 0 then delete product from cart
    if ($quantity == 0) {
        $sql = "DELETE FROM `cart` WHERE `cart_user_id` = $user_id AND `cart_product_id` = $product_id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $msg = translate("Product remove from cart successfully");
            $status = "success";
        } else {
            $msg = translate("Product remove from cart failed");
            $status = "error";
        }
    } else {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $quantity = $row['cart_quantity'] + $quantity;
            if ($quantity > 0) {
                // update quantity
                $sql = "UPDATE `cart` SET `cart_quantity` = $quantity WHERE `cart_user_id` = $user_id AND `cart_product_id` = $product_id";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $msg = translate("Quantity updated successfully");
                    $status = "success";
                } else {
                    $msg = translate("Quantity update failed");
                    $status = "error";
                }
            } else {
                // delete product from cart
                $sql = "DELETE FROM `cart` WHERE `cart_user_id` = $user_id AND `cart_product_id` = $product_id";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $msg = translate("Product remove from cart successfully");
                    $status = "success";
                } else {
                    $msg = translate("Product remove from cart failed");
                    $status = "error";
                }
            }
        } else {
            // insert into cart
            $sql = "INSERT INTO `cart`(`cart_user_id`, `cart_product_id`, `cart_quantity`) VALUES ($user_id, $product_id, $quantity)";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $msg = translate("Product add to cart successfully");
                $status = "success";
            } else {
                $msg = translate("Product add to cart failed");
                $status = "error";
            }
        }
    }


    $sql = "SELECT * FROM `cart` WHERE `cart_user_id` = $user_id AND `cart_product_id` = $product_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $quantity = $row['cart_quantity'];
    } else {
        $quantity = 0;
    }

    // json
    $response = [
        'msg' => $msg,
        'status' => $status,
        'total' => get_user_cart_total_price(),
    ];
} else {
    $response = [
        'status' => "success",
        'total' => get_user_cart_total(),
    ];
}
echo json_encode($response);
