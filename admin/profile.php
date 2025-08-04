<?php $title =  "Profile"; ?>
<?php include "layout/header.php"; ?>
<?php
$user_id = $_SESSION['user']['user_id'];
$user = get_user_by_id($_SESSION['user']['user_id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $errors = [];

    if (empty($name)) {
        $errors['name'] = translate('Name is required');
    } else if (strlen($name) < 3) {
        $errors['name'] = translate('Name must be at least 3 characters');
    } else if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors['name'] = translate('Only letters and white space allowed');
    }

    if (empty($email)) {
        $errors['email'] = translate('Email is required');
    } else {
        $sql_email = "SELECT * FROM users WHERE user_email = '$email' AND user_id != '$user_id'";
        $result_email = mysqli_query($conn, $sql_email);
        if (mysqli_num_rows($result_email) > 0) {
            $errors['email'] = translate('Email already exists');
        }
    }

    if (empty($phone)) {
        $errors['phone'] = translate('Phone is required');
    } elseif (!is_numeric($phone)) {
        $errors['phone'] = translate('Phone Number should contain only numbers');
    } else {
        $sql_phone = "SELECT * FROM users WHERE user_phone = '$phone' AND user_id != '$user_id'";
        $result_phone = mysqli_query($conn, $sql_phone);
        if (mysqli_num_rows($result_phone) > 0) {
            $errors['phone'] = translate('Phone already exists');
        }
    }


    if (empty($errors)) {

        $profile_picture = $_FILES['profile_picture'];

        if (!empty($profile_picture['name'])) {
            $profile_picture_name = $profile_picture['name'];
            $profile_picture_tmp = $profile_picture['tmp_name'];
            $profile_picture_size = $profile_picture['size'];
            $profile_picture_error = $profile_picture['error'];

            $profile_picture_ext = explode('.', $profile_picture_name);
            $profile_picture_ext = strtolower(end($profile_picture_ext));

            $allowed_ext = ['jpg', 'jpeg', 'png'];

            if (in_array($profile_picture_ext, $allowed_ext)) {
                if ($profile_picture_error === 0) {
                    if ($profile_picture_size < 1000000) {
                        $profile_picture_new_name = uniqid('', true) . '.' . $profile_picture_ext;
                        $profile_picture_destination = '../assets/img/profile/' . $profile_picture_new_name;

                        // check if directory exists
                        if (!is_dir('../assets/img/profile')) {
                            mkdir('../assets/img/profile');
                        }

                        if (move_uploaded_file($profile_picture_tmp, $profile_picture_destination)) {
                            if ($user['user_image'] != 'default.jpg') {
                                unlink('../assets/img/profile/' . $user['user_image']);
                            }
                            $sql_update = "UPDATE users SET user_name = '$name', user_email = '$email', user_phone = '$phone', user_image = '$profile_picture_new_name' WHERE user_id = '$user_id'";
                            $result_update = mysqli_query($conn, $sql_update);
                            if ($result_update) {
                                set_flash_message(translate('Profile Updated Successfully'), "success");
                                redirect('profile.php');
                            } else {
                                set_flash_message(translate('Failed to Update Profile'), "danger");
                                redirect('profile.php');
                            }
                        } else {
                            set_flash_message(translate('Failed to Update Profile'), "danger");
                            redirect('profile.php');
                        }
                    } else {
                        set_flash_message(translate('Profile Picture Size must be less than 1MB'), "danger");
                        redirect('profile.php');
                    }
                } else {
                    set_flash_message(translate('Profile Picture must be an image'), "danger");
                    redirect('profile.php');
                }
            } else {
                set_flash_message(translate('Profile Picture must be an image'), "danger");
                redirect('profile.php');
            }
        }

        $sql_update = "UPDATE `users` SET `user_name` = '$name', user_email = '$email', user_phone = '$phone' WHERE user_id = '$user_id'";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update) {
            set_flash_message(translate('Profile Updated Successfully'), "success");
            redirect('profile.php');
        } else {
            set_flash_message(translate('Failed to Update Profile'), "danger");
            redirect('profile.php');
        }
    }
}
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><?= translate('Personal Information') ?></h3>
            </div>
            <div class="card-body">
                <?= display_flash_message() ?>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <!-- profile picture -->
                        <div class="text-center">
                             <?php if (file_exists('../assets/img/profile/' . $user['user_image']) && $user['user_image'] != 'default.jpg') : ?>
                                <img src="../assets/img/profile/<?= $user['user_image'] ?>" alt="Profile Picture" class="img-fluid img-thumbnail rounded-circle" width="200px" id="profile_picture">
                            <?php else : ?>
                                <img src="../assets/img/profile/default.jpg" alt="Profile Picture" class="img-fluid img-thumbnail rounded-circle" width="200px" id="profile_picture">
                            <?php endif; ?>
                            <input type="file" name="profile_picture" id="profile_picture_input" class="d-none" accept="image/*">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group mb-3 col-lg-6 col-12">
                            <label for="name"><?= translate('Name') ?></label>
                            <input type="text" name="name" id="name" class="form-control" value="<?= $user['user_name'] ?>">
                            <span class="text-danger font-weight-bold" id="name_error"><?= isset($errors['name']) ? $errors['name'] : "" ?></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group mb-3 col-lg-6 col-12">
                            <label for="email"><?= translate('Email') ?></label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= $user['user_email'] ?>">
                            <span class="text-danger font-weight-bold" id="email_error"><?= isset($errors['email']) ? $errors['email'] : "" ?></span>
                        </div>
                        <div class="form-group mb-3 col-lg-6 col-12">
                            <label for="phone"><?= translate('Phone') ?></label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= $user['user_phone'] ?>">
                            <span class="text-danger font-weight-bold" id="phone_error"><?= isset($errors['phone']) ? $errors['phone'] : "" ?></span>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary"><?= translate('Update') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
<script>
    $(document).ready(function() {
        $('#profile_picture').click(function() {
            $('#profile_picture_input').click();
        });

        $('#profile_picture_input').change(function() {
            var file = $(this)[0].files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#profile_picture').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        });
    });
</script>