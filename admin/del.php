<?php

require_once '../loader.php';

global $db;
$type = $_GET['type'];
$id = $_GET['id'];

if ($type == 'post'){
	$db->insert("DELETE FROM posts WHERE id = '$id'");
	header('location:'.base_url().'admin/content.php?type=posts');
}else if ($type == 'del-post-thumb'){
	$db->insert("update posts SET file=NULL WHERE id = '$id'");
	header('location:'.base_url().'admin/edit.php?type=post&id='.$id);
}
else if ($type == 'hotel'){
	$db->insert("DELETE FROM hotels WHERE id = '$id'");
	header('location:'.base_url().'admin/content.php?type=hotels');
}else if ($type == 'user'){
	$db->insert("DELETE FROM `user` WHERE user_id = '$id'");
	header('location:'.base_url().'admin/users.php?type=list');
}