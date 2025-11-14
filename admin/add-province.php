<?php
global $db;
if ( isset( $_POST['submited'] ) ) {
	$province_fa = $_POST['fa'];
	$province_en = $_POST['en'];

	$res = $db->insert( "INSERT INTO city (city_fa,city_en) VALUES ('$province_fa','$province_en')" );

	if ( $res ) {
		$msg  = CITY_INSERTED;
		$dest = base_url() . 'admin/content.php?type=cities';
		require_once( '../msg-success.php' );
		exit;
	}else{
	    echo "failed";
	    exit;
    }

}

?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title"><?php echo ADD_PROVINCE; ?>
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <div class="col-sm-12">
            <form action="" method="post">
                <input type="hidden" name="submited" value="1">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="margin-h col-sm-12">
                                <label>نام به فارسی</label>
                                <input type="text" class="form-control text-center" name="fa">
                            </div>

                            <div class="margin-h col-sm-12">
                                <label for="">
                                    name in english
                                </label>
                                <input type="text" class="form-control text-center" name="en">
                            </div>
                            <div class="margin-h col-sm-12">
                                <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                                       value="<?php echo translator( 'ذخیره', 'save' ); ?>">
                            </div>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>