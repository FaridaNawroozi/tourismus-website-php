<?php

require_once 'loader.php';

// database
global $config;
global $db;
$db = new DataBase();

global $cwd;
$cwd = getcwd();

session_start();
date_default_timezone_set( 'Asia/Tehran' );

//common functions


function dump( $var ) {
	if ( is_array( $var ) ) {
		print_r( $var );
	} else if ( is_object( $var ) ) {
		var_export( $var );
	} else {
		echo $var;
	}
}

function is_login() {
	if ( isset( $_SESSION['user'] ) ) {
		return true;
	}

	return false;
}

function base_url() {
	global $config;

	return $config['base_url'];
}


function get_files( $id, $type ) {
	global $db;
	$result = $db->query( "SELECT `name` FROM `files` WHERE type='$type' AND type_id='$id'" );

	return $result;
}

function get_post_files( $id ) {
	global $db;
	$result = $db->single( "SELECT `file` FROM `posts` WHERE id='$id'" );

	return $result;
}

function get_lang() {
	global $config;

	return $config['lang'];
}

function translator( $fa, $en ) {
	$lang = get_lang();
	if ( $lang == 'fa' ) {
		return $fa;
	} else if ( $lang == 'en' ) {
		return $en;
	}

	return null;
}

function get_cities( $lang ) {
	global $db;
	$column = 'city_' . $lang;
	$cities = $db->query( "SELECT `$column` AS name,id FROM city" );

	return $cities;
}

function get_user_id() {
	if ( isset( $_SESSION['user'] ) ) {
		return $_SESSION['user']['id'];
	}

	return null;
}

function get_setting( $name, $lang ) {
	global $db;
	$cr = $db->single( "SELECT value_en,value_fa FROM settings WHERE key_name = '$name'" );

	return $cr[ "value_" . $lang ];
}

function is_admin() {
	if ( $_SESSION['user']['type'] == 1 ) {
		return true;
	}

	return false;
}

function get_uri() {
	global $config;

	return $config['base_uri'];
}

function set_likes( $id ) {
	$id = intval( $id );
	global $db;
	$name  = 'likes-' . $id;
	$likes = $db->single( "SELECT `count` FROM likes WHERE post = '$id'" );
	if ( isset( $_COOKIE[ $name ] ) ) {
		return $likes['count'];
	} else {
		if ( $likes != null ) {
			$likes = $likes['count'] + 1;
			$sql   = "UPDATE likes SET `count` = '$likes' WHERE post='$id'";
			$res   = $db->insert( $sql );

		} else {
			$likes = $likes['count'] + 1;
			$res   = $db->insert( "INSERT INTO likes (post,`count`) VALUES ('$id','$likes')" );

		}
		if ( $res ) {
			setcookie( $name, '1', time() + ( 86400 * 7 ), '/' );

			return $likes;
		} else {
			return 0;
		}
	}
}

function get_likes( $id ) {
	$id = intval( $id );
	global $db;
	$likes = $db->single( "SELECT `count` FROM likes WHERE post='$id'" );
	if ( $likes ) {
		return $likes['count'];
	}

	return 0;

}

function get_city_name($city){
	global $db;
	$data = $db->single("SELECT city_fa,city_en FROM city WHERE id='$city'");
	if (get_lang() == 'fa'){
		return $data['city_fa'];
	}else{
		return $data['city_en'];
	}
}