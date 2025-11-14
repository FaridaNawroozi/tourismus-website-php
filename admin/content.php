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
		case 'new-post':
			require_once '../admin/add-post.php';
			break;
		case 'posts':
			require_once '../admin/posts.php';
			break;
		case 'hotels':
			require_once '../admin/hotels.php';
			break;
		case 'add-hotel':
			require_once '../admin/add-hotel.php';
			break;
		case 'slides':
			require_once '../admin/slides.php';
			break;
		case 'cities':
			require_once '../admin/cities.php';
			break;
		case 'add-province':
			require_once('../admin/add-province.php');
			break;
		case 'add-district':
			require_once '../admin/add-district.php';
			break;
		case 'new-hotel':
			require_once '../admin/new-hotel.php';
			break;

		default:
			header( 'location:' . base_url() . 'panel.php' );
			exit;
	}
endif;
require_once '../footer.php';
