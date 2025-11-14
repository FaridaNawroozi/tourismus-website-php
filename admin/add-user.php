<?php
global $db;
if ( isset( $_POST['username'] ) ) {
	$username  = $_POST['username'];
	$email     = $_POST['email'];
	$user_type = $_POST['user_type'];
	$pass      = $_POST['pass'];
	$pass2     = $_POST['pass2'];

	if ( $pass == $pass2 ) {
		$sql = "INSERT INTO `user`(user_name,user_email,user_type,user_password) VALUES ('$username','$email','$user_type','$pass')";
		$res = $db->insert( $sql );
		if ( $res ) {
			$msg  = 'کاربر موردنظر با موفقیت عضو شد';
			$dest = base_url() . 'admin/content.php?type=posts';
			require_once( '../msg-success.php' );
			exit;
		}
	}


}


?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title"><?php echo NEW_USER; ?>
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="col-sm-6 margin-h">
                <label>نام کاربری / username</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">ایمیل / email</label>
                <input type="text" class="text-left form-control" name="email" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label>نوع کاربر</label>
                <select name="user_type" class="form-control">
                    <option value="1">ادمین</option>
                    <option value="2">کاربر عادی</option>
                </select>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">پسورد / password</label>
                <input type="password" class="text-left form-control" name="pass" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label>تایید رمز ورود / password confirm</label>
                <input type="password" class="text-left form-control" name="pass2" required>
            </div>

            <div class="col-sm-12">
                <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                       value="<?php echo translator( 'ذخیره', 'save' ); ?>">
            </div>

        </form>

    </div>
</div>