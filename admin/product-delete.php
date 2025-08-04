<?php $title = "Product Delete"; ?>
<?php include 'layout/header.php'; ?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM product WHERE product_id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // delete
        $sql = "DELETE FROM product WHERE product_id = $id";
        try {
            $conn->begin_transaction();

            // Delete related records in other tables
            $result = $conn->query($sql);

            if ($result === TRUE) {
                $conn->commit();
                set_flash_message(translate('Product deleted successfully'), 'success');
                unlink('assets/img/product/' . $row['product_image']);
                redirect('product.php');
            } else {
                $conn->rollback();
                set_flash_message(translate('Failed to delete product: ') . $conn->error, 'danger');
                redirect('product.php');
            }
        } catch (Exception $e) {
            $conn->rollback();
            translate('Failed to delete product because this product is used.', 'danger');
            redirect('product.php');
        }
    } else {
        set_flash_message(translate('No ID Found'), 'danger');
        redirect('product.php');
    }
} else {
    set_flash_message(translate('No ID Found'), 'danger');
    redirect('product.php');
}
