<?php
global $db;
if ( isset( $_POST['copyright_fa'] ) ) {
	$copyright_fa = $_POST['copyright_fa'];
	$copyright_en = $_POST['copyright_en'];
    global $db;
	$sql       = "UPDATE settings SET value_fa = '$copyright_fa',value_en = '$copyright_en' WHERE key_name = 'copyright'";
	$res       = $db->insert( $sql );
	if ( $res ) {
		$msg  = COPYRIGHT_SAVE;
		$dest = base_url() . 'admin/strings.php?type=copyright';
		require_once( '../msg-success.php' );
		exit;
	}

} else {
	$copyright_en = get_setting('copyright','en');
	$copyright_fa = get_setting('copyright','fa');
}


?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title">
                <?php echo COPYRIGHT_TEXT; ?>
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="col-sm-12 margin-h">
                <label> ویرایش متن کپی رایت(فارسی)</label>
                <textarea class=" form-control" name="copyright_fa" placeholder="متن کپی رایت" required><?php echo $copyright_fa; ?>
                </textarea>
            </div>

            <div class="col-sm-12 margin-h">
                <label>ویرایش متن کپی رایت(انگلیسی)</label>
                <textarea class=" form-control" name="copyright_en" placeholder="متن کپی رایت" required><?php echo $copyright_en; ?>
                </textarea>
            </div>

            <div class="col-sm-12">
                <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                       value="<?php echo SAVE; ?>">
            </div>

        </form>

    </div>
</div>