<?php
require_once '../loader.php';
if ( ! is_login() ) {
	header( 'location:' . base_url() . 'login' );
}

require_once getcwd().'\header.php';
require_once getcwd().'\top.php';
global $db;
if ( isset( $_POST['newpass'] ) ) {
	$pass      = $_POST['newpass'];
	$pass2     = $_POST['newpass2'];

	if ( $pass == $pass2 ) {
		$user = get_user_id();
		$sql = "UPDATE `user` SET user_password = '$pass' WHERE user_id = '$user'";
		$res = $db->insert( $sql );
		if ( $res ) {
			$msg  = 'رمز ورود تغییر کرد';
			$dest = base_url() . 'admin/users.php?type=list';
			require_once( '../msg-success.php' );
			exit;
		}
	}


}

?>

<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<h4 class="dashed-title"><?php echo CHANGE_PASSWORD; ?>
				<a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
				   class="btn btn-warning back">
					<i class="fa fa-arrow-left"></i>
				</a>
			</h4>
		</div>
		<form action="" method="post" enctype="multipart/form-data">
			<div class="col-sm-6 margin-h">
				<label class="pull-left">رمز ورود جدید / new password</label>
				<input type="password" class="text-left form-control" name="newpass" required>
			</div>

			<div class="col-sm-6 margin-h">
				<label>تایید رمز ورود جدید / new password confirm</label>
				<input type="password" class="text-left form-control" name="newpass2" required>
			</div>

			<div class="col-sm-12">
				<input type="submit" class="btn btn-block btn-success margin-h btn-lg"
				       value="<?php echo translator( 'ذخیره', 'save' ); ?>">
			</div>

		</form>

	</div>
</div>

<?php
require_once '../footer.php';
?>