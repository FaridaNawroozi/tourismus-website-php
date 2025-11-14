<?php

// login page

require_once 'loader.php';


require_once 'header.php';
require_once 'parts/top.php';

if (!isset($_POST['email'])) {
	require_once 'parts/menu.php';
    require_once 'parts/login-form.php';

} else {
    $email = $_POST['email'];
    $password = $_POST['password'];
    global $db;

    $sql = "SELECT * FROM user WHERE user_email = '$email'";
    $result = $db->single($sql);

    if ($result) {
        if ($result['user_password'] == $password) {


            $msg = "خوش آمدید!";
            $_SESSION['user']['id'] = $result['user_id'];
            $_SESSION['user']['name'] = $result['user_name'];
            $_SESSION['user']['email'] = $result['user_email'];
            $_SESSION['user']['type'] = $result['user_type'];
            $now = date('Y-m-d h:i:s');
            require_once('msg-success.php');
            exit;
        } else {
            $error= "رمز ورود اشتباه است";
            require_once('parts/login-form.php');
        }

    } else {

        $error= "لطفا ابتدا در سایت ثبت نام نمایید";
        require_once('parts/login-form.php');
    }
}

require_once 'parts/footer.php';
require_once 'parts/copyright.php';
require_once 'footer.php';