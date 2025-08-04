<?php $title =  "Category Add"; ?>
<?php include "layout/header.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];
    $category_status = $_POST['category_status'];

    $errors = [];

    if (empty($category_name)) {
        $errors['category_name'] = translate("Category name is required");
    } else if (strlen($category_name) < 3) {
        $errors['category_name'] = translate("Category name must be at least 3 characters");
    } else if (!preg_match("/^[a-zA-Z ]*$/", $category_name)) {
        $errors['category_name'] = translate("Only letters and white space allowed");
    } else {
        $sql_category = "SELECT * FROM category WHERE category_name = '$category_name' AND category_deleted_at IS NULL";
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
        $sql = "INSERT INTO category (category_name, category_status) VALUES ('$category_name', '$category_status')";
        $result = mysqli_query($conn, $sql);
        if ($result === TRUE) {
            set_flash_message(translate("Data inserted successfully"), 'success');
            redirect('category.php');
        } else {
            set_flash_message(translate("Failed to insert data: ") . $conn->error, 'danger');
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
                        <input type="text" class="form-control" name="category_name" id="category_name" placeholder="<?= translate('Enter category name') ?>" value="<?= isset($category_name) ? $category_name : '' ?>">
                        <?php if (isset($errors['category_name'])) : ?>
                            <span class="text-danger fw-bold"><?= $errors['category_name'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="category_status"><?= translate('Status') ?></label>
                        <select name="category_status" id="category_status" class="form-control">
                            <option value="1" <?= isset($category_status) && $category_status == 1 ? 'selected' : '' ?>><?= translate('Active') ?></option>
                            <option value="0" <?= isset($category_status) && $category_status == 0 ? 'selected' : '' ?>><?= translate('Inactive') ?></option>
                        </select>
                        <?php if (isset($errors['category_status'])) : ?>
                            <span class="text-danger fw-bold"><?= $errors['category_status'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary"><?= translate('Add Category') ?></button>
                    </div>
                </form>
            </div>
        </div>
        <br>
        <br>
    </div>
</div>
<?php include "layout/footer.php"; ?>