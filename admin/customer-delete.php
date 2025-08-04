<?php $title = "Product Delete"; ?>
<?php include 'layout/header.php'; ?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE user_id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // delete
        $sql = "DELETE FROM users WHERE user_id = $id";
        try {
            $conn->begin_transaction();
            // Delete related records in other tables
            $result = $conn->query($sql);

            if ($result === TRUE) {
                $conn->commit();
                set_flash_message('Data deleted successfully.', 'success');
                redirect('customer.php');
            } else {
                $conn->rollback();
                set_flash_message('Failed to delete data: ' . $conn->error, 'danger');
                redirect('customer.php');
            }
        } catch (Exception $e) {
            $conn->rollback();
            $msg = 'Failed to delete data because this data is used.';
            set_flash_message($msg, 'danger');
            redirect('customer.php');
        }
    } else {
        set_flash_message('No ID Found', 'danger');
        redirect('customer.php');
    }
} else {
    set_flash_message('No ID Found', 'danger');
    redirect('customer.php');
}
