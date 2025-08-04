<?php
require_once('../config/db.php');
if (isset($_SESSION['user']['user_role']) && $_SESSION['user']['user_role'] != 'admin') {
    set_flash_message(translate('You are not allowed to access this page'), 'danger');
    redirect('login.php');
} else if (!isset($_SESSION['user'])) {
    set_flash_message(translate('You are not allowed to access this page'), 'danger');
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $quantity = intval($_POST['quantity']) * -1;
    $description = $_POST['description'];
    $sql = "INSERT INTO product_stock (product_stock_product_id, product_stock_quantity, product_stock_description) VALUES ('$id', '$quantity', '$description')";
    $result = mysqli_query($conn, $sql);
    header('Content-Type: application/json');
    if ($result) {
        $sql_product = "SELECT * FROM `product` WHERE `product_id` = '$id'";
        $result_product = mysqli_query($conn, $sql_product);

        $product = mysqli_fetch_assoc($result_product);

        $new_quantity = $product['product_quantity'] + $quantity;

        $sql_update = "UPDATE `product` SET `product_quantity` = '$new_quantity' WHERE `product_id` = '$id'";
        $result_update = mysqli_query($conn, $sql_update);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
