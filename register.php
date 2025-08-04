<?php $title = "Register"; ?>
<?php include_once "layout/header.php"; ?>
<?php

$sql_states = "SELECT * FROM states";
$result_states = mysqli_query($conn, $sql_states);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $postcode = $_POST['postcode'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (empty($name)) {
        $errors['name'] = translate('Name is required');
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors['name'] = translate('Only letters and white space allowed');
    }

    if (empty($email)) {
        $errors['email'] = translate('Email is required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = translate('Invalid email format');
    } else {
        $sql_email = "SELECT * FROM users WHERE user_email = '$email'";
        $result_email = mysqli_query($conn, $sql_email);
        if (mysqli_num_rows($result_email) > 0) {
            $errors['email'] = translate('Email already exist');
        }
    }

    if (empty($phone_number)) {
        $errors['phone_number'] = translate('Phone number is required');
    } elseif (!preg_match("/^[0-9]*$/", $phone_number)) {
        $errors['phone_number'] = translate('Only numbers allowed');
    } else if ($phone_number[0] != '0' || $phone_number[1] != '1') {
        $errors['phone_number'] = translate('Phone number must start with 01');
    } else if (strlen($phone_number) != 10) {
        $errors['phone_number'] = translate('Phone number must be 10 digits');
    } else {
        $sql_phone_number = "SELECT * FROM users WHERE user_phone = '$phone_number'";
        $result_phone_number = mysqli_query($conn, $sql_phone_number);
        if (mysqli_num_rows($result_phone_number) > 0) {
            $errors['phone_number'] = translate('Phone number already exist');
        }
    }

    if (empty($address)) {
        $errors['address'] = translate('Address is required');
    } else if (strlen($address) < 10) {
        $errors['address'] = translate('Address must be at least 10 characters');
    }

    if (empty($city)) {
        $errors['city'] = translate('City is required');
    } else if (!preg_match("/^[a-zA-Z ]*$/", $city)) {
        $errors['city'] = translate('Only letters and white space allowed');
    }

    if (empty($state)) {
        $errors['state'] = translate('State is required');
    } else {
        $sql_state = "SELECT * FROM states WHERE state_id = '$state'";
        $result_state = mysqli_query($conn, $sql_state);
        if (mysqli_num_rows($result_state) == 0) {
            $errors['state'] = translate('Invalid state');
        }
    }

    if (empty($postcode)) {
        $errors['postcode'] = translate('Postcode is required');
    } elseif (!preg_match("/^[0-9]*$/", $postcode)) {
        $errors['postcode'] = translate('Only numbers allowed');
    } else if (strlen($postcode) != 5) {
        $errors['postcode'] = translate('Postcode must be 5 digits');
    }

    if (empty($password)) {
        $errors['password'] = translate('Password is required');
    } elseif (strlen($password) < 8) {
        $errors['password'] = translate('Password must be at least 8 characters');
    } else if (!preg_match("#[0-9]+#", $password)) {
        $errors['password'] = translate('Password must contain at least 1 number');
    } else if (!preg_match("#[A-Z]+#", $password)) {
        $errors['password'] = translate('Password must contain at least 1 uppercase letter');
    } else if (!preg_match("#[a-z]+#", $password)) {
        $errors['password'] = translate('Password must contain at least 1 lowercase letter');
    } else if (!preg_match("/[\'^£$%&*()}{@#~?><>,|=_+!-]/", $password)) {
        $errors['password'] = translate('Password must contain at least 1 special character');
    }

    if (empty($confirm_password)) {
        $errors['confirm_password'] = translate('Confirm password is required');
    } elseif ($password != $confirm_password) {
        $errors['confirm_password'] = translate('Confirm password must be same as password');
    }

    if (empty($errors)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (user_name, user_email, user_phone, user_address, user_city, user_state_id, user_postcode, user_password, user_role) VALUES ('$name', '$email', '$phone_number', '$address', '$city', '$state', '$postcode', '$password', 'customer')";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $last_id = mysqli_insert_id($conn);
            $sql_membership = "INSERT INTO user_membership (user_membership_user_id, user_membership_membership_id, user_membership_status, user_membership_start_date)
             VALUES ('$last_id', '1', '1', NOW())";
            $result_membership = mysqli_query($conn, $sql_membership);
            set_flash_message(translate('Register success'), 'success');
        } else {
            set_flash_message(translate('Register failed'), 'danger');
        }
        redirect('login.php');
    }
}

?>
<section id="portfolio" class="portfolio">
    <div class="container aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Register') ?></h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="" method="post" class="form-horizontal">
                            <?= display_flash_message() ?>
                            <div class="row">
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="name"><?= translate('Name') ?></label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="<?= translate('Enter name') ?>" value="<?= isset($_POST['name']) ? $_POST['name'] : '' ?>" autofocus>
                                    <?php if (isset($errors['name'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['name'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="email"><?= translate('Email') ?></label>
                                    <input type="email" class="form-control" name="email" id="email" placeholder="<?= translate('Enter email') ?>" value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>">
                                    <?php if (isset($errors['email'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['email'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="phone_number"><?= translate('Phone Number') ?></label>
                                    <input type="text" class="form-control" name="phone_number" id="phone" placeholder="<?= translate('Enter phone number') ?>" value="<?= isset($_POST['phone_number']) ? $_POST['phone_number'] : '' ?>">
                                    <?php if (isset($errors['phone_number'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['phone_number'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="address"><?= translate('Address') ?></label>
                                <textarea class="form-control" name="address" id="address" rows="3" placeholder="<?= translate('Enter address') ?>"><?= isset($_POST['address']) ? $_POST['address'] : '' ?></textarea>
                                <?php if (isset($errors['address'])) : ?>
                                    <span class="text-danger fw-bold"><?= $errors['address'] ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="row">
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="city"><?= translate('City') ?></label>
                                    <input type="text" class="form-control" name="city" id="city" placeholder="<?= translate('Enter city') ?>" value="<?= isset($_POST['city']) ? $_POST['city'] : '' ?>">
                                    <?php if (isset($errors['city'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['city'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="state"><?= translate('State') ?></label>
                                    <select name="state" id="state" class="form-control">
                                        <option value=""><?= translate('Select state') ?></option>
                                        <?php foreach ($result_states as $state) : ?>
                                            <option value="<?= $state['state_id'] ?>" <?= isset($_POST['state']) && $_POST['state'] == $state['state_id'] ? 'selected' : '' ?>><?= $state['state_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (isset($errors['state'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['state'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group mb-3 col-lg-4 col-12">
                                    <label for="postcode"><?= translate('Postcode') ?></label>
                                    <input type="text" class="form-control" name="postcode" id="postcode" placeholder="<?= translate('Enter postcode') ?>" value="<?= isset($_POST['postcode']) ? $_POST['postcode'] : '' ?>">
                                    <?php if (isset($errors['postcode'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['postcode'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group mb-3 col-lg-6 col-12">
                                    <label for="password"><?= translate('Password') ?></label>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="<?= translate('Enter password') ?>">
                                    <?php if (isset($errors['password'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['password'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group mb-3 col-lg-6 col-12">
                                    <label for="confirm_password"><?= translate('Confirm Password') ?></label>
                                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="<?= translate('Enter confirm password') ?>">
                                    <?php if (isset($errors['confirm_password'])) : ?>
                                        <span class="text-danger fw-bold"><?= $errors['confirm_password'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <button type="submit" class="btn btn-primary"><?= translate('Register') ?></button>
                                <a href="login.php" class="fw-bold"><?= translate("Already have an account? Login here") ?></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include_once "layout/footer.php"; ?>
<script>
    $(function() {
        $('#state').select2();
    })
    $('#postcode').on('keypress', function(e) {
        // number only and 5 digits only
        return (e.charCode >= 48 && e.charCode <= 57) && $(this).val().length < 5;

    })
</script>