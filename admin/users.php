<?php

require_once '../loader.php';

if ( ! is_login() ) {
	header( 'location:' . base_url() . 'login' );
}



require_once getcwd().'\header.php';
require_once getcwd().'\top.php';
if ( isset( $_GET['type'] ) ):

	switch ( $_GET['type'] ) {
		case 'add':
			if (!is_admin()){
				header( 'location:' . base_url() . 'panel' );
			}
			require_once '../admin/add-user.php';
			break;
		case 'list':
			if (!is_admin()){
				header( 'location:' . base_url() . 'panel' );
			}
			require_once '../admin/list-user.php';
			break;
		case 'profile':
			require_once '../admin/edit.php?type=user';
			break;

		default:
			header( 'location:' . base_url() . 'panel.php' );
			exit;
	}
endif;
require_once '../footer.php';
