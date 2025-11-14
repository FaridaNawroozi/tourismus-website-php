<?php
global $db;
if ( isset( $_POST['title-fa'] ) ) {
	$title_fa   = $_POST['title-fa'];
	$title_en   = $_POST['title-en'];
	$text_fa    = $_POST['text-fa'];
	$text_en    = $_POST['text-en'];
	$phone      = $_POST['phone'];
	$email      = $_POST['email'];
	$address_fa = $_POST['address_fa'];
	$address_en = $_POST['address_en'];
	$district   = $_POST['district'];
    $uploads = $_FILES;
    $files = array();

    foreach ($uploads as $upload){
        if ($upload['name']){
            $files[] = $upload;
        }
    }

	$user_id = get_user_id();

	$now     = date( 'Y-m-d h:i:s' );
	$sql     = "INSERT INTO hotels (title_fa,title_en,text_fa,text_en,create_date,phone,email,address_fa,address_en,`user`,district) VALUES ('$title_fa','$title_en','$text_fa','$text_en','$now','$phone','$email','$address_fa','$address_en','$user_id','$district')";
	$res = $db->insert( $sql );
	$last_id = $db->inserted_id();

	$i = 1;
	foreach($files as $file){
		$file_name = 'hotel-' . time().'-'.$i. '.jpg';
		$file_dir = str_replace('admin','',getcwd()).'/uploads/hotels/' . $file_name;
		$move_res = move_uploaded_file( $file['tmp_name'], $file_dir );
		$db->insert("INSERT INTO files (`type`,`name`,`user`,type_id) VALUES ('hotel','$file_name','$user_id','$last_id')");
		$i++;
	}
	if ( $res ) {
		$msg  = 'هتل موردنظر با موفقیت ذخیره شد';
		$dest = base_url() . 'admin/content.php?type=hotels';
		require_once( '../msg-success.php' );
		exit;
	}

}


?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title">هتل جدید
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="col-sm-6 margin-h">
                <label>عنوان هتل</label>
                <input type="text" class="form-control" name="title-fa" placeholder="عنوان" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">Post title</label>
                <input type="text" class="text-left form-control" name="title-en" placeholder="title" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label>شماره تماس / Phone number</label>
                <input type="text" class="text-left form-control" name="phone" placeholder="Phone number" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">ایمیل / email</label>
                <input type="text" class="text-left form-control" name="email" placeholder="email" required>
            </div>

            <div class="col-sm-6 margin-h">
                <label>آدرس</label>
                <input type="text" class="text-left form-control" name="address_fa" placeholder="آدرس به فارسی"
                       required>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">address</label>
                <input type="text" class="text-left form-control" name="address_en" placeholder="address in english"
                       required>
            </div>


            <div class="col-sm-6 margin-h">
                <label>توضیحات درباره هتل</label>
                <textarea class="form-control" name="text-fa" placeholder="متن" required>
				</textarea>
            </div>

            <div class="col-sm-6 margin-h">
                <label class="pull-left">hotel description</label>
                <textarea class="form-control" name="text-en" placeholder="text" required>
				</textarea>
            </div>

            <div class="col-sm-12 margin-h">
                <div class="border">
                    <div class="row">
                        <div class="col-sm-6">
                            <input type="file" class="form-control margin-h" name="photo1" required>
                        </div>
                        <div class="col-sm-6">
                            <input type="file" class="form-control margin-h" name="photo2">
                        </div>
                        <div class="col-sm-6">
                            <input type="file" class="form-control margin-h" name="photo3">
                        </div>
                        <div class="col-sm-6">
                            <input type="file" class="form-control margin-h" name="photo4">
                        </div>
                        <div class="col-sm-6">
                            <input type="file" class="form-control margin-h" name="photo5">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 margin-h">
                <div class="col-sm-3">
                    <select class="province form-control selectpicker" name="province" required>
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
                        <option disabled="disabled" selected="selected"><?php echo CHOOSE_DISTRICT; ?></option>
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