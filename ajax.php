<?php

require_once 'loader.php';
switch ( $_POST['type'] ) {

	case 'selection':
		$province = $_POST['province'];
		global $db;
		$district = $db->query( "SELECT id,district_fa as fa,district_en as en FROM district WHERE city = '$province'" );

		$output = "<option selected disabled>" . DISTRICT_SELECT . "</option>";
		foreach ( $district as $item ) {
			$output .= "<option value='" . $item['id'] . "'>" . translator( $item['fa'], $item['en'] ) . "</option>";
		}
		echo $output;
			break;

	case 'admin_cities':
		$province = $_POST['province'];
		global $db;
		$district = $db->query( "SELECT id,district_fa as fa,district_en as en FROM district WHERE city = '$province'" );

		$output = "<option selected disabled>" . DISTRICT_SELECT . "</option>";
		foreach ( $district as $item ) {
			$output .= "<option value='" . $item['id'] . "'>" . $item['fa'] . "/" . $item['en'] . "</option>";
		}
		echo $output;
			break;

	case 'login':
//		login codes
		break;

	case 'likes':

		$id = intval($_POST['id']);
		$likes['count'] = set_likes($id);
		echo json_encode($likes);
		break;
}