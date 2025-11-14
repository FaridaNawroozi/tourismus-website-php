<?php

require_once '../loader.php';

if ( ! is_login() ) {
	header( 'location:' . base_url() . 'login' );
}

if (!is_admin()){
	header( 'location:' . base_url() . 'panel' );
}


require_once getcwd().'\header.php';
require_once getcwd().'\top.php';
if ( isset( $_GET['type'] ) ):

	switch ( $_GET['type'] ) {
		case 'copyright':
			require_once '../admin/copyright.php';
			break;
		case 'contact':
			require_once '../admin/contact.php';
			break;
		default:
			header( 'location:' . base_url() . 'panel.php' );
			exit;
	}
endif;
require_once '../footer.php';
