<?php $title = "Change Password"; ?>
<?php include 'layout/header.php'; ?>
<?php

$user_id  = $_SESSION['user']['user_id'];

$sql_user = "SELECT * FROM users WHERE user_id = '$user_id'";
$result_user = mysqli_query($conn, $sql_user);
$user = mysqli_fetch_assoc($result_user);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = array();

    if (empty($old_password)) {
        $errors['old_password'] = translate('Old password is required');
    } else {
        if (password_verify($old_password, $user['user_password'])) {
        } else {
            $errors['old_password'] = translate('Old password is incorrect');
        }
    }

    if (empty($new_password)) {
        $errors['new_password'] = translate('New password is required');
    } else {
        if (strlen($new_password) < 6) {
            $errors['new_password'] = translate('New password must be at least 6 characters');
        } else {
            if ($new_password == $old_password) {
                $errors['new_password'] = translate('New password must be different from old password');
            } else {
                if ($new_password == $confirm_password) {
                } else {
                    $errors['confirm_password'] = translate('Confirm password is not match');
                }
            }
        }
    }

    if (empty($confirm_password)) {
        $errors['confirm_password'] = translate('Confirm password is required');
    } else {
        if ($new_password == $confirm_password) {
        } else {
            $errors['confirm_password'] = translate('Confirm password is not match');
        }
    }

    if (count($errors) == 0) {
        $password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE `users` SET `user_password` = '$password' WHERE `user_id` = '$user_id'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            set_flash_message('Password updated successfully', 'success');
        } else {
            set_flash_message('Failed to update password', 'danger');
        }
        redirect('change-password.php');
    }
}
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><?= translate('Change Password') ?></h3>
            </div>
            <div class="card-body">
                <?= display_flash_message() ?>
                <form action="" method="post">
                    <div class="form-group mb-3">
                        <label for="old_password"><?= translate('Old Password') ?></label>
                        <input type="password" name="old_password" id="old_password" class="form-control <?= isset($errors['old_password']) ? 'is-invalid' : '' ?>" placeholder="Old Password" value="<?= isset($old_password) ? $old_password : '' ?>">
                        <?php if (isset($errors['old_password'])) : ?>
                            <div class="invalid-feedback">
                                <?= $errors['old_password'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="new_password"><?= translate('New Password') ?></label>
                        <input type="password" name="new_password" id="new_password" class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" placeholder="New Password" value="<?= isset($new_password) ? $new_password : '' ?>">
                        <?php if (isset($errors['new_password'])) : ?>
                            <div class="invalid-feedback">
                                <?= $errors['new_password'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="confirm_password"><?= translate('Confirm Password') ?></label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" placeholder="Confirm Password" value="<?= isset($confirm_password) ? $confirm_password : '' ?>">
                        <?php if (isset($errors['confirm_password'])) : ?>
                            <div class="invalid-feedback">
                                <?= $errors['confirm_password'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary"><?= translate('Update Password') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php'; ?>