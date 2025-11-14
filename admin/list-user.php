<?php

global $db;
$users = $db->query( "SELECT * FROM `user` ORDER BY user_id DESC " );
?>

<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<h4 class="dashed-title"><?php echo USERS; ?>
				<a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;" class="btn btn-warning back">
					<i class="fa fa-arrow-left"></i>
				</a>
			</h4>
			<a class="btn btn-default" href="<?php echo base_url().'admin/users.php?type=add'; ?>">افزودن کاربر جدید</a>
		</div>
		<?php foreach ( $users as $user ): ?>
			<div class="col-sm-6">
				<div class="post" style="<?php if ($user['user_type']==1){echo "border-right-color:gold";} ?>">
					<div class="row">
						<div class="col-sm-9">
							<h3>
								<?php

								echo ($user['user_type'] == 2)?'نام کاربر:'.$user['user_name']:'نام مدیر: '.$user['user_name']; ?>
							</h3>
							<h4 style="color:#ccc">
								<?php echo "ایمیل: " . $user['user_email']; ?>
							</h4>
							<p>
<!--								--><?php //echo translator( $post['text_fa'], $post['text_en'] ); ?>
							</p>
						</div>
						<div class="col-sm-3">
							<a href="edit.php?type=user&id=<?php echo $user['user_id']; ?> " class="btn btn-info btn-block margin-h">ویرایش</a>
							<a href="del.php?type=user&id=<?php echo $user['user_id']; ?> " class="btn btn-danger btn-block margin-h">حذف</a>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

	</div>
</div>