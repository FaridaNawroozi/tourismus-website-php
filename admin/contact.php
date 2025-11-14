<?php
global $db;
if ( isset( $_POST['submited'] ) ) {
	$data['email']      = $_POST['email'];
	$data['phone']      = $_POST['phone'];
	$data['address_fa'] = $_POST['address_fa'];
	$data['address_en'] = $_POST['address_en'];
	$data['facebook']   = $_POST['facebook'];
	$data['twitter']    = $_POST['twitter'];
	$data['instagram']  = $_POST['instagram'];
	$data['telegram']   = $_POST['telegram'];

    global $db;
	foreach ( $data as $key => $value ) {
		$sql = "UPDATE settings SET `value_fa`='$value' WHERE key_name = '$key'";
		$res = $db->insert( $sql );
	}


	if ( $res ) {
		$msg  = INFO_UPDATED;
		$dest = base_url() . 'admin/strings.php?type=contact';
		require_once( '../msg-success.php' );
		exit;
	}

}

?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title"><?php echo CONTACT_INFO; ?>
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="submited" value="1">
            <div class="col-sm-12 margin-h">
                <label><?php echo translator( 'آدرس', 'address' ); ?></label>
                <textarea class=" form-control" name="address_fa"
                          placeholder="<?php echo translator( 'آدرس', 'address' ); ?>"><?php echo get_setting('address_fa','fa'); ?></textarea>
            </div>

            <div class="col-sm-12 margin-h">
                <label><?php echo translator( 'آدرس انگلیسی', 'english address' ); ?></label>
                <textarea class=" form-control" name="address_en"
                          placeholder="<?php echo translator( 'آدرس', 'address' ); ?>"><?php echo get_setting('address_en','fa'); ?></textarea>
            </div>


            <div class="col-sm-12 margin-h">
                <label><?php echo translator( 'شماره تماس', 'phones' ); ?></label>
                <textarea class=" form-control" name="phone"
                          placeholder="<?php echo translator( 'شماره تماس', 'phones' ); ?>"><?php echo get_setting('phone','fa'); ?></textarea>
            </div>
            <div class="col-sm-12 margin-h">
                <label><?php echo translator( 'ایمیل', 'email' ); ?></label>
                <input type="text" class=" form-control" name="email"
                       placeholder="<?php echo translator( 'ایمیل', 'email' ); ?>"
                       value="<?php echo get_setting('email','fa'); ?>">
            </div>

            <div class="col-sm-3 margin-h">
                <label><?php echo translator( 'فیسبوک', 'facebook' ); ?></label>
                <input type="text" class=" form-control" name="facebook"
                       placeholder="<?php echo translator( 'فیسبوک', 'facebook' ); ?>"
                       value="<?php echo get_setting( 'facebook','fa' ); ?>">
            </div>

            <div class="col-sm-3 margin-h">
                <label><?php echo translator( 'توییتر', 'twitter' ); ?></label>
                <input type="text" class=" form-control" name="twitter"
                       placeholder="<?php echo translator( 'توییتر', 'twitter' ); ?>"
                       value="<?php echo get_setting( 'twitter','fa' ); ?>">
            </div>

            <div class="col-sm-3 margin-h">
                <label><?php echo translator( 'اینستاگرام', 'instagram' ); ?></label>
                <input type="text" class=" form-control" name="instagram"
                       placeholder="<?php echo translator( 'اینستاگرام', 'instagram' ); ?>"
                       value="<?php echo get_setting( 'instagram','fa' ); ?>">
            </div>

            <div class="col-sm-3 margin-h">
                <label><?php echo translator( 'تلگرام', 'telegram' ); ?></label>
                <input type="text" class=" form-control" name="telegram"
                       placeholder="<?php echo translator( 'تلگرام', 'telegram' ); ?>"
                       value="<?php echo get_setting( 'telegram','fa' ); ?>">
            </div>

            <div class="col-sm-12">
                <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                       value="<?php echo translator( 'ذخیره', 'save' ); ?>">
            </div>

        </form>

    </div>
</div>