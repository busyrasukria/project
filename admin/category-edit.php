<?php $title =  "Category Edit"; ?>
<?php include "layout/header.php"; ?>
<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM category WHERE category_id = '$id' AND category_deleted_at IS NULL";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $category_name = $row['category_name'];
        $category_status = $row['category_status'];
    } else {
        set_flash_message(translate("No ID Found"), 'danger');
        redirect('category.php');
    }
} else {
    set_flash_message(translate("No ID Found"), 'danger');
    redirect('category.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];
    $category_status = $_POST['category_status'];

    $errors = [];

    if (empty($category_name)) {
        $errors['category_name'] = translate("Category name is required");
    } else {
        $sql_category = "SELECT * FROM category WHERE category_name = '$category_name' AND category_deleted_at IS NULL AND category_id != '$id'";
        $result = mysqli_query($conn, $sql_category);
        if (mysqli_num_rows($result) > 0) {
            $errors['category_name'] = translate("Category name already exist");
        } else {
            $category_name = mysqli_real_escape_string($conn, $category_name);
        }
    }
    if ($category_status == "") {
        $errors['category_status'] = translate("Status is required");
    } else if (!in_array($category_status, [0, 1])) {
        $errors['category_status'] = translate("Status is invalid");
    } else {
        $category_status = mysqli_real_escape_string($conn, $category_status);
    }

    if (count($errors) == 0) {
        $sql = "UPDATE category SET category_name = '$category_name', category_status = '$category_status' WHERE category_id = '$id'";
        $result = mysqli_query($conn, $sql);
        if ($result === TRUE) {
            set_flash_message(translate("Category updated successfully"), 'success');
            redirect('category.php');
        } else {
            set_flash_message(translate("Failed to update category: ") . $conn->error, 'danger');
            redirect('category.php');
        }
    }
}
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12 mb-5 pb-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= translate($title) ?> </h5>
                <?= display_flash_message() ?>
                <form action="" method="post">
                    <div class="form-group mb-3">
                        <label for="category_name"><?= translate('Category Name') ?></label>
                        <input type="text" class="form-control" name="category_name" id="category_name" placeholder="<?= translate('Enter category name') ?>" value="<?= $category_name ?>">
                        <?php if (isset($errors['category_name'])) : ?>
                            <span class="text-danger fw-bold"><?= $errors['category_name'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="category_status"><?= translate('Status') ?></label>
                        <select name="category_status" id="category_status" class="form-control">
                            <option value="1" <?= $category_status == 1 ? 'selected' : '' ?>><?= translate('Active') ?></option>
                            <option value="0" <?= $category_status == 0 ? 'selected' : '' ?>><?= translate('Inactive') ?></option>
                        </select>
                        <?php if (isset($errors['category_status'])) : ?>
                            <span class="text-danger fw-bold"><?= $errors['category_status'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary"><?= translate('Edit Category') ?></button>
                    </div>
                </form>
            </div>
        </div>
        <br>
        <br>
    </div>
</div>
<?php include "layout/footer.php"; ?>