<?php $title =  "Product Registration"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_category = "SELECT * FROM category WHERE category_deleted_at IS NULL";
$result_category = mysqli_query($conn, $sql_category);

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql_product = "SELECT * FROM product WHERE product_id = '$product_id'";
    $result_product = mysqli_query($conn, $sql_product);
    $product = mysqli_fetch_assoc($result_product);
    if (!$product) {
        set_flash_message(translate('Product not found'), 'danger');
        redirect('product.php');
    }
} else {
    set_flash_message(translate('Product not found'), 'danger');
    redirect('product.php');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_category = $_POST['product_category'];
    $product_status = $_POST['product_status'];
    $product_description = $_POST['product_description'];
    $product_image = $_FILES['product_image'];
    $error = [];
    if (empty($product_name)) {
        $error['product_name'] = translate('Product name is required');
    } else if (strlen($product_name) > 100) {
        $error['product_name'] = translate('Product name should be less than 100 characters');
    } else {
        $sql = "SELECT * FROM product WHERE product_name = '$product_name' AND product_id != '$product_id'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $error['product_name'] = translate('Product name already exists');
        }
    }

    if (empty($product_price)) {
        $error['product_price'] = translate('Product price is required');
    } else if (!is_numeric($product_price)) {
        $error['product_price'] = translate('Product price should be numeric');
    } else if ($product_price <= 0) {
        $error['product_price'] = translate('Product price should be greater than 0');
    }

    if (empty($product_category)) {
        $error['product_category'] = translate('Product category is required');
    } else {
        $sql = "SELECT * FROM category WHERE category_id = '$product_category' AND category_deleted_at IS NULL";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) == 0) {
            $error['product_category'] = translate('Product category is invalid');
        }
    }

    if ($product_status == "") {
        $error['product_status'] = translate('Product status is required');
    } else if (!in_array($product_status, [0, 1])) {
        $error['product_status'] = translate('Product status is invalid');
    }


    if (empty($product_description)) {
        $error['product_description'] = translate('Product description is required');
    } else if (strlen($product_description) > 1000) {
        $error['product_description'] = translate('Product description should be less than 1000 characters');
    }
    if (empty($error)) {
        if (!empty($product_image['name'])) {
            $product_image_name = time() . '_' . $product_image['name'];
            $product_image_tmp = $product_image['tmp_name'];
            $product_image_size = $product_image['size'];
            $product_image_error = $product_image['error'];
            $product_image_type = $product_image['type'];
            $product_image_ext = explode('.', $product_image_name);
            $product_image_actual_ext = strtolower(end($product_image_ext));
            $allowed = ['jpg', 'jpeg', 'png'];
            if (in_array($product_image_actual_ext, $allowed)) {
                if ($product_image_error === 0) {
                    if ($product_image_size < 5000000) {
                        $product_image_name_new = uniqid('', true) . '.' . $product_image_actual_ext;
                        $product_image_destination = '../assets/img/product/' . $product_image_name_new;
                        move_uploaded_file($product_image_tmp, $product_image_destination);
                        if ($product['product_image'] && file_exists('../assets/img/product/' . $product['product_image'])) {
                            if ($product['product_image'] != 'no-image.png') {
                                unlink('../assets/img/product/' . $product['product_image']);
                            }
                        }
                        $sql = "UPDATE product SET product_name = '$product_name', product_price = '$product_price', product_description = '$product_description', product_image = '$product_image_name_new', product_category_id = '$product_category', product_status = '$product_status' WHERE product_id = '$product_id'";
                        $result = mysqli_query($conn, $sql);
                        if ($result) {
                            set_flash_message(translate('Product updated successfully'), 'success');
                            redirect('product-edit.php?id=' . $product_id);
                        } else {
                            set_flash_message(translate('Failed to update product'), 'danger');
                            redirect('product-edit.php?id=' . $product_id);
                        }
                    } else {
                        $error['product_image'] = translate('Product image size should be less than 5MB');
                    }
                } else {
                    $error['product_image'] = translate('Failed to upload product image');
                }
            } else {
                $error['product_image'] = translate('Product image should be in jpg, jpeg or png format');
            }
        } else {
            $product_image_name = $product['product_image'];
            $sql = "UPDATE product SET product_name = '$product_name', product_price = '$product_price', product_description = '$product_description', product_category_id = '$product_category', product_status = '$product_status' WHERE product_id = '$product_id'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                set_flash_message(translate('Product updated successfully'), 'success');
                redirect('product-edit.php?id=' . $product_id);
            } else {
                set_flash_message(translate('Failed to update product'), 'danger');
                redirect('product-edit.php?id=' . $product_id);
            }
        }
    }
}
?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= translate($title) ?></h5>
                <?= display_flash_message() ?>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row mb-3">
                        <label for="product_name" class="col-sm-2 col-form-label"><?= translate('Product Name') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-4">
                            <input type="text" name="product_name" class="form-control" id="product_name" value="<?= $product['product_name'] ?>">
                            <?php if (isset($error['product_name'])) : ?>
                                <span class="text-danger"><?= $error['product_name'] ?></span>
                            <?php endif; ?>
                        </div>
                        <label for="product_price" class="col-sm-2 col-form-label"><?= translate('Unit Price (RM)') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-4">
                            <input type="text" name="product_price" class="form-control" id="product_price" value="<?= $product['product_price'] ?>">
                            <?php if (isset($error['product_price'])) : ?>
                                <span class="text-danger"><?= $error['product_price'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="product_category" class="col-sm-2 col-form-label"><?= translate('Category') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-4 col-12">
                            <select name="product_category" id="product_category" class="form-control">
                                <option value=""><?= translate('Select Category') ?></option>
                                <?php while ($row_category = mysqli_fetch_assoc($result_category)) : ?>
                                    <option value="<?= $row_category['category_id'] ?>" <?= $row_category['category_id'] == $product['product_category_id'] ? 'selected' : '' ?>><?= $row_category['category_name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                            <?php if (isset($error['product_category'])) : ?>
                                <span class="text-danger"><?= $error['product_category'] ?></span>
                            <?php endif; ?>
                        </div>
                        <label for="product_status" class="col-sm-2 col-form-label"><?= translate('Status') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-4 col-12">
                            <select name="product_status" id="product_status" class="form-control">
                                <option value="1" <?= $product['product_status'] == 1 ? 'selected' : '' ?>><?= translate('Active') ?></option>
                                <option value="0" <?= $product['product_status'] == 0 ? 'selected' : '' ?>><?= translate('Inactive') ?></option>
                            </select>
                            <?php if (isset($error['product_status'])) : ?>
                                <span class="text-danger"><?= $error['product_status'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="product_description" class="col-sm-2 col-form-label"><?= translate('Product Description') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <textarea name="product_description" id="product_description" rows="5" cols="100"><?= $product['product_description'] ?></textarea>
                            <?php if (isset($error['product_description'])) : ?>
                                <span class="text-danger"><?= $error['product_description'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="product_image" class="col-sm-2 col-form-label"><?= translate('Product Image') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <?php if ($product['product_image'] && file_exists('../assets/img/product/' . $product['product_image'])) : ?>
                                <img src="../assets/img/product/<?= $product['product_image'] ?>" alt="Product Image" class="img-fluid img-thumbnail rounded" id="product_img" style="width: 200px; height: 200px;">
                            <?php else : ?>
                                <img src="../assets/img/product/no-image.png" alt="Product Image" class="img-fluid img-thumbnail rounded" id="product_img" style="width: 200px; height: 200px;">
                            <?php endif; ?>
                            <input hidden type="file" name="product_image" id="product_image" accept="image/*">
                            <?php if (isset($error['product_image'])) : ?>
                                <br><span class="text-danger"><?= $error['product_image'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-10 offset-sm-2">
                            <button type="submit" class="btn btn-primary"><?= translate('Update') ?></button>
                            <button type="button" class="btn btn-secondary"
                                onclick="window.location.href='product.php'"><?= translate('Back') ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
<script>
    $('#product_price').on('input', function() {
        this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    });

    $('#product_image').change(function() {
        var file = $(this)[0].files[0];
        var fileReader = new FileReader();
        fileReader.onloadend = function() {
            $('#product_img').attr('src', fileReader.result);
        }
        fileReader.readAsDataURL(file);
    });

    $('#product_img').click(function() {
        $('#product_image').click();
    });
</script>