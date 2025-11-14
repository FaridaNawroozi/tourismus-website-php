<?php
if (!isset($dest)){
    $dest = base_url()."panel.php";
}
header( 'refresh:3; url='.$dest ); ?>
<div style="text-align: center">
    <img style="margin-top:25px" src="<?php echo base_url(); ?>img/success.png">
    <h4>
		<?php if ( isset( $msg ) ) {
			echo $msg;
		} ?>
    </h4>
</div>
