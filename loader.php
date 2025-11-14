<?php

// this file load all necessary files
require_once 'config.php';
require_once 'database.php';
require_once 'payment.php';
require_once 'common.php';
global $config;

if ( isset( $_COOKIE['lang'] ) ) {
	$config['lang'] = $_COOKIE['lang'];
	require_once "lang/" . $_COOKIE['lang'] . ".php";
} else {
	require_once "lang/" . $config['lang'] . ".php";
}

