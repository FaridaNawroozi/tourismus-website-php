<?php


require_once 'loader.php';

require_once 'header.php';
require_once 'parts/top.php';
require_once 'parts/menu.php';
$city = $_GET['city'];
if (!is_numeric($city)){
	echo "<h4 class='text-center margin-h'>محتوایی یافت نشد</h4>";
}else{
	require_once 'parts/cat-content.php';
}

require_once 'parts/footer.php';
require_once 'parts/copyright.php';
require_once 'footer.php';