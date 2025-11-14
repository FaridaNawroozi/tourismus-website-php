<?php

// login page

require_once 'loader.php';

require_once 'header.php';
require_once 'parts/top.php';

if (!isset($_POST['email'])) {
    if (!is_login()) {
        require_once 'parts/register-form.php';
    } else {
        echo "<div class='text-center margin-h'><h4>امکان ثبت نام وجود ندارد. ابتدا خارج شوید.</h4><a href='" . base_url() . 'logout.php' . "'>خروج</a></div>";
    }

} else {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass1 = $_POST['password'];
    $pass2 = $_POST['password2'];
    $now = date('Y-m-d h:i:s');

    global $db;
    $sql = "SELECT * FROM user WHERE user_email ='$email'";
    $result = $db->single($sql);
    if (!$result) {
        if ($pass1 == $pass2) {
            $sql = "INSERT INTO user (user_email,user_name,user_password,user_register_at,user_type) VALUES ('$email','$name','$pass1','$now',2)";
            $temp = $db->insert($sql);
            if ($temp) {
	            $dest = 'login.php';
            	$msg = "با موفقیت ثبت نام شدید";
	            require_once 'msg-success.php';
            }
        } else {
            $error = "رمز های ورود با هم تطابق ندارند";
            require_once('parts/register-form.php');
        }
    } else {
        $error = "این ایمیل قبلا ثبت شده است";
        require_once('parts/register-form.php');
    }
}

require_once 'parts/footer.php';
require_once 'parts/copyright.php';
require_once 'footer.php';