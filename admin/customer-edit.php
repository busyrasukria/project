<?php $title =  "Customer Update"; ?>
<?php include "layout/header.php"; ?>
<?php

if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE user_id = '$customer_id' AND user_role = 'customer'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['user_name'];
        $phone = $row['user_phone'];
        $email = $row['user_email'];
        $address = $row['user_address'];
        $city = $row['user_city'];
        $postcode = $row['user_postcode'];
        $state = $row['user_state_id'];
    } else {
        set_flash_message(translate('No ID Found'), 'danger');
        redirect('customer.php');
    }
}


$sql_states = "SELECT * FROM states";
$result_states = mysqli_query($conn, $sql_states);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postcode = $_POST['postcode'];
    $state = $_POST['state'];
    $error = [];

    if (empty($name)) {
        $error['name'] = translate('Name is required');
    } else if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $error['name'] = translate('Only letters and white space allowed');
    } else if (strlen($name) < 3) {
        $error['name'] = translate('Name must be at least 3 characters');
    }

    if (empty($phone)) {
        $error['phone'] = translate('Phone Number is required');
    } else if (!ctype_digit($phone)) {
        // Check if the phone number contains only digits
        $error['phone'] = translate('Phone Number should contain only numbers');
    } else {
        $sql = "SELECT * FROM users WHERE user_phone = '$phone' AND user_role = 'customer' AND user_id != '$customer_id'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $error['phone'] = translate('Phone Number already exists');
        }
    }


    if (!empty($email)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'Invalid email format';
        } else {
            $sql = "SELECT * FROM users WHERE user_email = '$email' AND user_role = 'customer' AND user_id != '$customer_id'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                $error['email'] = translate('Email already exist');
            }
        }
    }

    if (!empty($address) || !empty($city) || !empty($postcode) || !empty($state)) {

        if (empty($address)) {
            $error['address'] = translate('Address is required');
        } else if (strlen($address) < 10) {
            $error['address'] = translate('Address must be at least 10 characters');
        }

        if (empty($city)) {
            $error['city'] = translate('City is required');
        } else if (!preg_match("/^[a-zA-Z ]*$/", $city)) {
            $error['city'] = translate('Only letters and white space allowed');
        } else if (strlen($city) < 3) {
            $error['city'] = translate('City must be at least 3 characters');
        }
        if (empty($postcode)) {
            $error['postcode'] = translate('Postcode is required');
        } else if (!preg_match("/^[0-9]*$/", $postcode)) {
            $error['postcode'] = translate('Only numbers allowed');
        } else if (strlen($postcode) != 5) {
            $error['postcode'] = translate('Postcode must be 5 characters');
        }

        if (empty($state)) {
            $error['state'] = translate('State is required');
        } else {
            $sql = "SELECT * FROM states WHERE state_id = '$state'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) == 0) {
                $error['state'] = translate('State is invalid');
            }
        }
    }


    if (empty($error)) {
        if (empty($address) && empty($city) && empty($postcode) && empty($state)) {
            if (empty($email)) {
                $sql = "UPDATE users SET user_name = '$name', user_phone = '$phone' WHERE user_id = '$customer_id'";
            } else {
                $sql = "UPDATE users SET user_name = '$name', user_phone = '$phone', user_email = '$email' WHERE user_id = '$customer_id'";
            }
        } else {
            if (empty($email)) {
                $sql = "UPDATE users SET user_name = '$name', user_phone = '$phone', user_address = '$address', user_city = '$city', user_postcode = '$postcode', user_state_id = '$state' WHERE user_id = '$customer_id'";
            } else {
                $sql = "UPDATE users SET user_name = '$name', user_phone = '$phone', user_email = '$email', user_address = '$address', user_city = '$city', user_postcode = '$postcode', user_state_id = '$state' WHERE user_id = '$customer_id'";
            }
        }
        if (mysqli_query($conn, $sql)) {
            set_flash_message(translate('Customer updated successfully'), 'success');
            redirect('customer-edit.php?id=' . $customer_id);
        } else {
            set_flash_message(translate('Something went wrong!'), 'danger');
            redirect('customer-edit.php?id=' . $customer_id);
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
                <form name="myForm" method="POST" action="">
                    <div class="row mb-3">
                        <label for="name" class="col-sm-2 col-form-label"><?= translate('Name') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" id="name" value="<?= isset($name) ? $name : '' ?>">
                            <?php if (isset($error['name'])) : ?> <span class="text-danger"><?= $error['name'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="phone" class="col-sm-2 col-form-label"><?= translate('Phone Number') ?><span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" name="phone" class="form-control" id="phone" value="<?= isset($phone) ? $phone : '' ?>">
                            <?php if (isset($error['phone'])) : ?>
                                <span class="text-danger"><?= $error['phone'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="email" class="col-sm-2 col-form-label"><?= translate('Email') ?></label>
                        <div class="col-sm-10">
                            <input type="email" name="email" class="form-control" id="email" value="<?= isset($email) ? $email : '' ?>">
                            <?php if (isset($error['email'])) : ?>
                                <span class="text-danger"><?= $error['email'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="address" class="col-sm-2 col-form-label"><?= translate('Address') ?></label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="address" id="address" rows="3"><?= isset($address) ? $address : '' ?></textarea>
                            <?php if (isset($error['address'])) : ?>
                                <span class="text-danger"><?= $error['address'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="city" class="col-sm-2 col-form-label"><?= translate('City') ?></label>
                        <div class="col-sm-2">
                            <input type="text" name="city" class="form-control" id="city" value="<?= isset($city) ? $city : '' ?>">
                            <?php if (isset($error['city'])) : ?>
                                <span class="text-danger"><?= $error['city'] ?></span>
                            <?php endif; ?>
                        </div>

                        <label for="postcode" class="col-sm-1 col-form-label"><span style="font-size: 15px;"><?= translate('Postcode') ?></span></label>
                        <div class="col-sm-3">
                            <input type="text" name="postcode" class="form-control" id="postcode" value="<?= isset($postcode) ? $postcode : '' ?>">
                            <?php if (isset($error['postcode'])) : ?>
                                <span class="text-danger"><?= $error['postcode'] ?></span>
                            <?php endif; ?>
                        </div>
                        <label for="state" class="col-sm-1 col-form-label"><?= translate('State') ?></label>
                        <div class="col-sm-3">
                            <select class="form-select" name="state" id="state">
                                <option value=""><?= translate('Choose...') ?></option>
                                <?php foreach ($result_states as $row) : ?>
                                    <option value="<?= $row['state_id'] ?>" <?= isset($state) && $state == $row['state_id'] ? 'selected' : '' ?>><?= $row['state_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($error['state'])) : ?>
                                <span class="text-danger"><?= $error['state'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-10 offset-2">
                            <button type="submit" class="btn btn-primary"><?= translate('Update') ?></button>
                            <a href="customer.php" class="btn btn-secondary"><?= translate('Back') ?></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>