<?php $title = "Category Delete"; ?>
<?php include 'layout/header.php'; ?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM category WHERE category_id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // delete
        $sql = "DELETE FROM category WHERE category_id = $id";
        try {
            $conn->begin_transaction();

            // Delete related records in other tables
            $result = $conn->query($sql);

            if ($result === TRUE) {
                $conn->commit();
                set_flash_message(translate('Category deleted successfully'), 'success');
                redirect('category.php');
            } else {
                $conn->rollback();
                set_flash_message(translate('Failed to delete category: ') . $conn->error, 'danger');
                redirect('category.php');
            }
        } catch (Exception $e) {
            $conn->rollback();
            set_flash_message(translate('Failed to delete category because this category is used.'), 'danger');
            redirect('category.php');
        }
    } else {
        set_flash_message(translate('No ID Found'), 'danger');
        redirect('category.php');
    }
} else {
    set_flash_message(translate('No ID Found'), 'danger');
    redirect('category.php');
}
