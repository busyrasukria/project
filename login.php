<?php $title = "Login"; ?>
<?php include_once "layout/header.php"; ?>
<?php
if (isset($_SESSION['customer'])) {
  redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $errors = [];

  if (empty($email)) {
    $errors['email'] = translate("Email is required");
  } else {
    $email = mysqli_real_escape_string($conn, $email);
  }
  if (empty($password)) {
    $errors['password'] = translate("Password is required");
  } else {
    $password = mysqli_real_escape_string($conn, $password);
  }

  if (count($errors) == 0) {
    $sql = "SELECT * FROM `users` WHERE `user_email` = '$email'  OR `user_username` = '$email' AND `user_deleted_at` IS NULL";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
      $user = mysqli_fetch_assoc($result);
      if (password_verify($password, $user['user_password'])) {
        if ($user['user_role'] == 'admin') {
          $_SESSION['user'] = $user;
          redirect('admin/index.php');
        } else {
          $_SESSION['customer'] = $user;
          redirect('index.php');
        }
      } else {
        set_flash_message('Invalid email or password', 'danger');
      }
    } else {
      set_flash_message('Invalid email or password', 'danger');
    }
  }
}

?>
<section id="portfolio" class="portfolio">
  <div class="container aos-init aos-animate" data-aos="fade-up">
    <div class="section-title">
      <h2><?= translate('Login') ?></h2>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <form action="" method="post">
              <?= display_flash_message() ?>
              <div class="form-group mb-3">
                <label for="email"><?= translate('Email') ?></label>
                <input type="text" class="form-control" name="email" id="email" placeholder="<?= translate('Enter email') ?>" value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>">
                <?php if (isset($errors['email'])) : ?>
                  <div class="text-danger fw-bold"><?= $errors['email'] ?></div>
                <?php endif; ?>
              </div>
              <div class="form-group mb-3">
                <label for="password"><?= translate('Password') ?></label>
                <input type="password" class="form-control" name="password" id="password" placeholder="<?= translate('Enter password') ?>">
                <?php if (isset($errors['password'])) : ?>
                  <div class="text-danger fw-bold"><?= $errors['password'] ?></div>
                <?php endif; ?>
              </div>
              <div class="form-group mb-3">
                <button type="submit" class="btn btn-primary"><?= translate('Login') ?></button>
                <a href="register.php" class="fw-bold"><?= translate("Don't have an account? Register here") ?></a>
                <div>
                  <br>

                </div>

              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include_once "layout/footer.php"; ?>