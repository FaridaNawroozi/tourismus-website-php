<?php
require_once '../loader.php';
global $db;
require_once getcwd() . '\header.php';
require_once getcwd() . '\top.php';
$type = $_GET['type'];

if ( ! isset( $_POST['id'] ) && $type == 'user' ) {
	$id = get_user_id();
} else {
	$id = $_GET['id'];
}


if ( $type == 'post' ): ?>

	<?php
	if ( isset( $_POST['title-fa'] ) ) {
		$title_fa = $_POST['title-fa'];
		$title_en = $_POST['title-en'];
		$text_fa  = $_POST['text-fa'];
		$text_en  = $_POST['text-en'];
		$category = $_POST['category'];
		$district = $_POST['district'];
		$now      = date( 'Y-m-d h:i:s' );
		$user_id  = get_user_id();
		if ( isset( $_FILES['photo'] ) ) {
			$temp = explode( '.', $_FILES['photo']['name'] );
			$format    = '.'.strtolower(end($temp));
			$file_name = 'post-' . time() . $format;
			$file_dir  = 'c:/wamp/www/afra/uploads/posts/' . $file_name;
			$move_res  = move_uploaded_file( $_FILES['photo']['tmp_name'], $file_dir );
			if ( ! $move_res ) {
				$file_name = null;
			}
			$sql = "UPDATE posts SET title_fa = '$title_fa',title_en = '$title_en',text_fa='$text_fa',text_en='$text_en',`type`='$category',district='$district',`file`='$file_name' WHERE id='$id'";
		} else {
			$sql = "UPDATE posts SET title_fa = '$title_fa',title_en = '$title_en',text_fa='$text_fa',text_en='$text_en',`type`='$category',district='$district' WHERE id='$id'";
		}


		$res = $db->insert( $sql );
		if ( $res ) {
			$msg  = 'پست موردنظر با موفقیت ویرایش شد';
			$dest = base_url() . 'admin/content.php?type=posts';
			require_once( '../msg-success.php' );
			exit;
		}

	} else {
		$post = $db->single( "SELECT * FROM posts WHERE id = '$id'" );
		if ( ! $post ) {
			echo "required post not found";
			exit;
		}
	}


	?>

    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h4 class="dashed-title">ویرایش پست
                    <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                       class="btn btn-warning back">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                </h4>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="col-sm-6 margin-h">
                    <label>عنوان پست</label>
                    <input type="text" class="form-control" name="title-fa" value="<?php echo $post['title_fa']; ?>"
                           placeholder="عنوان" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label class="pull-left">Post title</label>
                    <input type="text" class="text-left form-control" name="title-en"
                           value="<?php echo $post['title_en']; ?>" placeholder="title" required>
                </div>
                <div class="col-sm-6 margin-h">
                    <label>متن پست</label>
                    <textarea class="form-control" name="text-fa" placeholder="متن"
                              required><?php echo $post['text_fa']; ?></textarea>
                </div>
                <div class="col-sm-6 margin-h">
                    <label class="pull-left">Post text</label>
                    <textarea class="form-control" name="text-en" placeholder="text"
                              required><?php echo $post['text_en']; ?></textarea>
                </div>
                <div class="col-sm-6 margin-h">
                    <label><?php echo translator( 'دسته بندی: ', 'category: ' ); ?></label>
                    <select class="form-control" name="category" required>
                        <option disabled><?php echo translator( 'نوع مطلب را انتخاب کنید', 'select post type' ); ?></option>
                        <option value="city" <?php if ( $post['type'] == 'city' ) {
							echo "selected";
						} ?> ><?php echo translator( 'شهر', 'city' ); ?></option>
                        <option value="post" <?php if ( $post['type'] == 'post' ) {
							echo "selected";
						} ?>><?php echo translator( 'پست', 'post' ); ?></option>
                        <option value="area" <?php if ( $post['type'] == 'area' ) {
							echo "selected";
						} ?>><?php echo translator( 'مناطق گردشگری', 'tourist area' ); ?></option>
                    </select>
                </div>

                <div class="col-sm-6 margin-h">
                    <label><?php echo translator( 'انتخاب موقعیت', 'location' ); ?></label>
                    <div class="row">
                        <div class="col-sm-6">
                            <select class="province form-control selectpicker" name="province">
                                <option disabled="disabled" selected="selected"><?PHP echo CHOOSE_PROVINCE; ?></option>
								<?php
								$cities = get_cities( translator( 'fa', 'en' ) );
								foreach ( $cities as $city ) {
									echo "<option  value='" . $city['id'] . "'>" . $city['name'] . "</option>";
								}
								?>
                            </select>
                        </div>
                        <!--------shahr-kabol------->
                        <div class="col-sm-6">
                            <select class="district form-control selectpicker" name="district" required>
                                <option value="<?php echo $post['district']; ?>" selected>
									<?php
									global $db;
									$dis      = $post['district'];
									$district = $db->single( "SELECT * FROM district WHERE id='$dis'" );
									echo $district['district_fa'] . " / " . $district['district_en'];
									?>
                                </option>
                                <option disabled="disabled"><?php echo CHOOSE_DISTRICT; ?></option>
                            </select>
                        </div>
                    </div>
                </div>

				<?php if ( $post['file'] ): ?>
                    <div class="col-sm-6 margin-h">
                        <div class="row">
                            <div class="col-sm-8">
                                <label></label>
                                <img style="max-width:100%"
                                     src="<?php echo base_url() . 'uploads/posts/' . $post['file']; ?>">

                            </div>
                            <div class="col-sm-4">
                                <a href="<?php echo base_url() . 'admin/del.php?type=del-post-thumb&id=' . $post['id']; ?>"
                                   class="btn btn-danger">حذف</a>
                            </div>
                        </div>
                    </div>
				<?php else: ?>
                    <div class="col-sm-6 margin-h">
                        <label><?php echo translator( 'فایل', 'file' ); ?></label>
                        <input class="form-control" type="file" name="photo" required>
                    </div>
				<?php endif; ?>


                <div class="col-sm-12">
                    <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                           value="<?php echo translator( 'ویرایش', 'save' ); ?>">
                </div>

            </form>

        </div>
    </div>
<?php elseif ( $type == 'hotel' ): ?>
	<?php

	if ( isset( $_POST['title-fa'] ) ) {
		$title_fa   = $_POST['title-fa'];
		$title_en   = $_POST['title-en'];
		$text_fa    = $_POST['text-fa'];
		$text_en    = $_POST['text-en'];
		$district   = $_POST['district'];
		$now        = date( 'Y-m-d h:i:s' );
		$user_id    = get_user_id();
		$phone      = $_POST['phone'];
		$email      = $_POST['email'];
		$address_fa = $_POST['address_fa'];
		$address_en = $_POST['address_en'];

		if ( isset( $_FILES['photo'] ) ) {
			$file_name = 'post-' . time() . '.jpg';
			$file_dir  = 'c:/wamp/www/afra/uploads/posts/' . $file_name;
			$move_res  = move_uploaded_file( $_FILES['photo']['tmp_name'], $file_dir );

			if ( ! $move_res ) {
				$file_name = null;
			}
			$sql = "UPDATE posts SET title_fa = '$title_fa',title_en = '$title_en',text_fa='$text_fa',text_en='$text_en',`type`='$type',district='$district',`file`='$file_name' WHERE id='$id'";

		} else {
			$sql = "UPDATE hotels SET title_fa = '$title_fa',title_en = '$title_en',text_fa='$text_fa',text_en='$text_en',district='$district',phone ='$phone',email = '$email',address_fa ='$address_fa',address_en = '$address_en' WHERE id='$id'";
		}


		$res = $db->insert( $sql );
		if ( $res ) {
			$msg  = 'هتل موردنظر با موفقیت ویرایش شد';
			$dest = base_url() . 'admin/content.php?type=hotels';
			require_once( '../msg-success.php' );
			exit;
		}

	} else {
		$hotel = $db->single( "SELECT * FROM hotels WHERE id = '$id'" );
		if ( ! $hotel ) {
			echo "required hotel not found";
			exit;
		}
	}

	?>

    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h4 class="dashed-title">ویرایش هتل
                    <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                       class="btn btn-warning back">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                </h4>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="col-sm-6 margin-h">
                    <label>عنوان هتل</label>
                    <input value="<?php echo $hotel['title_fa']; ?>" type="text" class="form-control" name="title-fa"
                           placeholder="عنوان" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label class="pull-left">hotel title</label>
                    <input value="<?php echo $hotel['title_en']; ?>" type="text" class="text-left form-control"
                           name="title-en" placeholder="title" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label>شماره تماس / Phone number</label>
                    <input value="<?php echo $hotel['phone']; ?>" type="text" class="text-left form-control"
                           name="phone" placeholder="Phone number" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label class="pull-left">ایمیل / email</label>
                    <input value="<?php echo $hotel['email']; ?>" type="text" class="text-left form-control"
                           name="email" placeholder="email" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label>آدرس</label>
                    <input type="text" value="<?php echo $hotel['address_fa']; ?>" class="text-left form-control"
                           name="address_fa" placeholder="آدرس به فارسی"
                           required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label class="pull-left">address</label>
                    <input value="<?php echo $hotel['address_en']; ?>" type="text" class="text-left form-control"
                           name="address_en" placeholder="address in english"
                           required>
                </div>


                <div class="col-sm-6 margin-h">
                    <label>توضیحات درباره هتل</label>
                    <textarea class="form-control" name="text-fa" placeholder="متن"
                              required><?php echo $hotel['text_fa']; ?></textarea>
                </div>

                <div class="col-sm-6 margin-h">
                    <label class="pull-left">hotel description</label>
                    <textarea class="form-control" name="text-en" placeholder="text"
                              required><?php echo $hotel['text_en']; ?></textarea>
                </div>

                <div class="col-sm-12 margin-h">
                    <div class="col-sm-3">
                        <select class="province form-control selectpicker" name="province">
                            <option disabled="disabled" selected="selected"><?PHP echo CHOOSE_PROVINCE; ?></option>
							<?php
							$cities = get_cities( translator( 'fa', 'en' ) );
							foreach ( $cities as $city ) {
								echo "<option  value='" . $city['id'] . "'>" . $city['name'] . "</option>";
							}
							?>
                        </select>
                    </div>
                    <!--------shahr-kabol------->
                    <div class="col-sm-3">
                        <select class="district form-control selectpicker" name="district" required>
                            <option value="<?php echo $hotel['district']; ?>" selected>
								<?php
								global $db;
								$dis      = $hotel['district'];
								$district = $db->single( "SELECT * FROM district WHERE id='$dis'" );
								echo $district['district_fa'] . " / " . $district['district_en'];
								?>
                            </option>
                            <option disabled="disabled"><?php echo CHOOSE_DISTRICT; ?></option>
                        </select>
                    </div>
                </div>

                <div class="col-sm-12">
                    <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                           value="<?php echo translator( 'ذخیره', 'save' ); ?>">
                </div>

            </form>

        </div>
    </div>

<?php elseif ( $type == 'user' ):
	if ( isset( $_POST['user_name'] ) ) {

		$user_name = $_POST['user_name'];
		$email     = $_POST['user_email'];
		$user_id   = get_user_id();
		$pass      = $_POST['password'];

		$now = date( 'Y-m-d h:i:s' );
		$sql = "UPDATE `user` SET user_name = '$user_name',user_email='$email',user_password='$pass' WHERE user_id = '$id' ";
		$res = $db->insert( $sql );

		if ( $res ) {
			$msg  = 'کاربر موردنظر با موفقیت اصلاح شد';
			$dest = base_url() . 'admin/users.php?type=list';
			require_once( '../msg-success.php' );
			exit;
		}

	} else {
		$user     = $db->single( "SELECT * FROM `user` WHERE user_id = '$id'" );
		$username = $user['user_name'];
		$email    = $user['user_email'];
		$pass     = $user['user_password'];
	}

	?>
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h4 class="dashed-title">ویرایش کاربر
                    <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                       class="btn btn-warning back">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                </h4>
            </div>
            <form action="" method="post">
                <div class="col-sm-6 margin-h">
                    <label>نام کاربر:</label>
                    <input type="text" class="form-control" value="<?php echo $username; ?>" name="user_name" required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label>ایمیل</label>
                    <input type="text" class="text-left form-control" value="<?php echo $email; ?>" name="user_email"
                           required>
                </div>

                <div class="col-sm-6 margin-h">
                    <label>رمز ورود</label>
                    <input type="password" class="text-left form-control" value="<?php echo $pass; ?>" name="password"
                           required>
                </div>

                <div class="col-sm-12">
                    <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                           value="<?php echo translator( 'بروزرسانی', 'update' ); ?>">
                </div>

            </form>

        </div>
    </div>
	<?php

endif;
require_once '../footer.php';

?>
