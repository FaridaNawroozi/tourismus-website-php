<?php

require_once 'loader.php';

if (!is_login()){
	header('location:'.base_url().'login');
}

require_once 'admin/header.php';
require_once 'admin/top.php';
if (is_admin()){
	require_once 'admin/settings.php';
}else{
	require_once 'admin/user-panel.php';
}
require_once 'footer.php';