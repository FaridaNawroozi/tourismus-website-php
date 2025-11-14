<?php

require_once 'loader.php';
$lang = $_GET['lang'];
if (isset($_GET['redirect'])){
	$redirect = $_GET['redirect'];
}else{
	$redirect = '/afra/index.php';
}

setcookie('lang',$lang,time() + 24*60*60*7,'/');
header('location:'.$redirect);