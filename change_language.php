<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['language'] = $_POST['lang'];
} else if ($_GET['lang']) {
    if ($_GET['lang'] == 'bm') {
        $_SESSION['language'] = 'bm';
    } else if ($_GET['lang'] == 'en') {
        $_SESSION['language'] = 'en';
    }
    header('Location: ' . $_SERVER['HTTP_REFERER']);
}
