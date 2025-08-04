<?php
//require __DIR__ . '/../vendor/autoload.php';

//use PHPMailer\PHPMailer\PHPMailer;
//use PHPMailer\PHPMailer\Exception;
// Start session
session_start();
// Set time zone
date_default_timezone_set('Asia/Kuala_Lumpur');

// database connection config
$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "luxurey_furniture";

// Connect to database server
$conn = mysqli_connect($db_host, $db_username, $db_password, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// config for email stmp
//$host_email = "smtp.gmail.com";
//$port_email = "587";
//$smtpSecure = "tls";
//$username_email = "";
//$password_email = ""; //password app
//$from_email = $username_email;
//$from_name = setting('site_name');


// Set default language in the session if not already set
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'bm';
}
$selectedLanguage = isset($_SESSION['language']) ? $_SESSION['language'] : 'bm';
$languageFile = include "language/{$selectedLanguage}.php";


// Function to redirect to a url
function redirect($url)
{
    echo "<script>window.location.href='" . $url . "'</script>";
    die();
}

// Alert message
function alert($text, $type)
{
    $msg = "<div class='alert alert-" . $type . " alert-dismissible fade show' role='alert'>
                <strong>" . $text . "</strong>
                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    <span aria-hidden='true'>&times;</span>
                </button>
            </div>";
    return $msg;
}

// flash message
function set_flash_message($text, $type = 'info')
{
    $_SESSION['flash_message'] = [
        'text' => $text,
        'type' => $type,
    ];
}

// Display flash message
function display_flash_message()
{
    if (isset($_SESSION['flash_message'])) {
        $text = $_SESSION['flash_message']['text'];
        $type = $_SESSION['flash_message']['type'];

        echo alert($text, $type);

        // Clear the flash message to ensure it's only displayed once
        unset($_SESSION['flash_message']);
    }
}

function print_array($array)
{
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
function translate($key)
{
    return $key;
    global $languageFile;
    if (isset($languageFile[$key])) {
        return $languageFile[$key];
    } else {
        // check in file log.txt if the key is exist not, if not exist, write the key in log.txt

        $log = fopen("log.txt", "r");
        $exist = false;
        while (!feof($log)) {
            $line = fgets($log);
            if (trim($line) == trim($key)) {
                $exist = true;
                break;
            }
        }

        if (!$exist) {
            $log = fopen("log.txt", "a");
            $txt = $key . "\n";
            fwrite($log, $txt);
            fclose($log);
        }

        return $key;
    }
}
function get_user_by_id($id)
{
    global $conn;
    $query = "SELECT * FROM users WHERE user_id = '$id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    return $user;
}
function get_user_cart()
{
    global $conn;
    $user_id = $_SESSION['customer']['user_id'];
    $query = "SELECT * FROM cart WHERE cart_user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    return $result;
}

function get_user_cart_total()
{
    global $conn;
    $user_id = $_SESSION['customer']['user_id'];
    $query = "SELECT SUM(cart_quantity) AS total FROM cart WHERE cart_user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function get_user_cart_total_price()
{
    global $conn;
    $user_id = $_SESSION['customer']['user_id'];
    $query = "SELECT SUM(cart_quantity * product_price) AS total FROM cart JOIN product ON cart.cart_product_id = product.product_id WHERE cart_user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}



function setting($setting_name)
{
    global $conn;

    $sql = "SELECT * FROM `settings` WHERE `setting_name` = '$setting_name'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['setting_value'];
    } else {
        return '';
    }
}
