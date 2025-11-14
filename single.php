<?php

require_once 'loader.php';

require_once 'header.php';
require_once 'parts/top.php';
require_once 'parts/menu.php';

$id = $_GET['id'];
if (!is_numeric($id)){
	echo "<h4 class='text-center margin-h'>مطلب مورد نظر یافت نشد</h4>";
}else{
	require_once 'parts/single-content.php';
}

require_once 'parts/footer.php';
require_once 'parts/copyright.php';
require_once 'footer.php';