<?php

	require_once '../../conndb.php';


$s_id			= $_POST['u_id'];
$pword			= $_POST['pword'];
$full_name		= $_POST['full_name'];	
$user_code			= $_POST['user_code'];

$sql_get = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$s_id'");
$resulta = $sql_get->fetch_assoc();

$k = $resulta['pword'];
if($pword == $k || $pword == '' ){
	$_pword = $k;
}
else{
	
	$_pword  = $_POST['pword'];
}

$myquery->query("UPDATE `rm_system_users` SET 	`full_name` = '$full_name',
												`user_code` = '$user_code',
												`pword` = '$_pword'
 
											WHERE `users_num` = '$s_id';");

?>