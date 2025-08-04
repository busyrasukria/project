<?php
require_once "config/db.php";
header('content-type: application/json');

// check if user is logged in
if (!isset($_SESSION['customer']['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => translate('Please login first')]);
    exit;
}

$customer_id = $_SESSION['customer']['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $membership_id = $_POST['membership_id'];
    $sql = "SELECT * FROM `membership` WHERE `membership_id` = '$membership_id' AND `membership_status` = '1'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 0) {
        echo json_encode(['status' => 'error', 'message' => translate('Membership not found')]);
        exit;
    }
    $membership = mysqli_fetch_assoc($result);

    // check if user already have membership

    // CHECK IF STILL HAVE ACTIVE MEMBERSHIP
    $currentDate = date('Y-m-d H:i:s');
    $sql = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$customer_id' AND `user_membership_status` = '1' AND `user_membership_membership_id` = '$membership_id' AND `user_membership_end_date` > '$currentDate'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['status' => 'error', 'message' => translate('You already have membership')]);
        exit;
    }

    // check if that membership still pending
    $sql = "SELECT * FROM `user_membership` WHERE `user_membership_user_id` = '$customer_id' AND `user_membership_status` = '2'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['status' => 'error', 'message' => translate('Membership request still pending')]);
        exit;
    }

    // insert membership
    $sql = "INSERT INTO `user_membership` (`user_membership_user_id`, `user_membership_membership_id`, `user_membership_status`)
     VALUES ('$customer_id', '$membership_id', '2')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => translate('Membership request sent')]);
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => translate('Membership request failed')]);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => translate('Method not allowed')]);
    exit;
}
