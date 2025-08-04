<?php $title =  "Setting"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_states = "SELECT * FROM states";
$result_states = mysqli_query($conn, $sql_states);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_name = $_POST['site_name'];
    $site_email = $_POST['site_email'];
    $site_phone = $_POST['site_phone'];
    $site_whatsapp = $_POST['site_whatsapp'];
    $site_facebook = $_POST['site_facebook'];
    $site_instagram = $_POST['site_instagram'];
    $site_address1 = $_POST['site_address1'];
    $site_address2 = $_POST['site_address2'];
    $site_address_postcode = $_POST['site_address_postcode'];
    $site_address_city = $_POST['site_address_city'];
    $site_address_state = $_POST['site_address_state'];

    $sql_update = "UPDATE `settings` SET `setting_value` = '$site_name' WHERE `setting_name` = 'site_name';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_email' WHERE `setting_name` = 'site_email';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_phone' WHERE `setting_name` = 'site_phone_number';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_whatsapp' WHERE `setting_name` = 'site_whatsapp';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_facebook' WHERE `setting_name` = 'site_facebook';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_instagram' WHERE `setting_name` = 'site_instagram';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_address1' WHERE `setting_name` = 'site_address1';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_address2' WHERE `setting_name` = 'site_address2';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_address_postcode' WHERE `setting_name` = 'site_address_postcode';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_address_city' WHERE `setting_name` = 'site_address_city';";
    $sql_update .= "UPDATE `settings` SET `setting_value` = '$site_address_state' WHERE `setting_name` = 'site_address_state';";
    $result_update = mysqli_multi_query($conn, $sql_update);
    if ($result_update) {
        set_flash_message('Shop information updated successfully', 'success');
    } else {
        set_flash_message('Failed to update shop information', 'danger');
    }
    redirect('setting.php');
}

?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><?= translate('Shop Information') ?></h3>
            </div>
            <div class="card-body">
                <?= display_flash_message() ?>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label for="site_name"><?= translate('Site Name') ?></label>
                        <input type="text" name="site_name" id="site_name" class="form-control" value="<?= setting('site_name') ?>">
                    </div>
                    <div class="form-group mb-3 row">
                        <div class="col-md-6">
                            <label for="site_email"><?= translate('Site Email') ?></label>
                            <input type="text" name="site_email" id="site_email" class="form-control" value="<?= setting('site_email') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="site_phone"><?= translate('Site Phone') ?></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+<?= setting('site_phone_contry') ?></span>
                                </div>
                                <input type="text" name="site_phone" id="site_phone" class="form-control" value="<?= setting('site_phone_number') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <div class="col-md-4">
                            <label for="site_whatsapp"><?= translate('Site Whatsapp') ?></label>
                            <input type="text" name="site_whatsapp" id="site_whatsapp" class="form-control" value="<?= setting('site_whatsapp') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="site_facebook"><?= translate('Site Facebook') ?></label>
                            <input type="text" name="site_facebook" id="site_facebook" class="form-control" value="<?= setting('site_facebook') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="site_instagram"><?= translate('Site Instagram') ?></label>
                            <input type="text" name="site_instagram" id="site_instagram" class="form-control" value="<?= setting('site_instagram') ?>">
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <div class="col-md-6">
                            <label for="site_address1"><?= translate('Site Address 1') ?></label>
                            <input type="text" name="site_address1" id="site_address1" class="form-control" value="<?= setting('site_address1') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="site_address2"><?= translate('Site Address 2') ?></label>
                            <input type="text" name="site_address2" id="site_address2" class="form-control" value="<?= setting('site_address2') ?>">
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <div class="col-md-4">
                            <label for="site_address_postcode"><?= translate('Site Address Postcode') ?></label>
                            <input type="text" name="site_address_postcode" id="site_address_postcode" class="form-control" value="<?= setting('site_address_postcode') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="site_address_city"><?= translate('Site Address City') ?></label>
                            <input type="text" name="site_address_city" id="site_address_city" class="form-control" value="<?= setting('site_address_city') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="site_address_state"><?= translate('Site Address State') ?></label>
                            <select name="site_address_state" id="site_address_state" class="form-control">
                                <option value=""><?= translate('Select State') ?></option>
                                <?php foreach ($result_states as $row_states) : ?>
                                    <option value="<?= $row_states['state_name'] ?>" <?= strtolower(setting('site_address_state')) == strtolower($row_states['state_name']) ? 'selected' : '' ?>><?= $row_states['state_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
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