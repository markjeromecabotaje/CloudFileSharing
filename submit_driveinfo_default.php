<?php 
@ob_start();
@session_start();
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
include 'conndb.php';
include 'cfs_functions.php';


$date_now           = $date->format('Y-m-d H:i:s');
			

$val = $_POST['check'];
$userid = $_POST['userid'];
$driveid = $_POST['driveid'];
$driveinfo_num = $_POST['driveinfo_num'];
$branch_user = $_POST['branch_user'];
/* $idcart = $_POST['systid']; */

if($val == "0") {
	$exec2 = $myquery->query("UPDATE `rm_system_driveinfo` SET `branch` = 0 WHERE `user_id` = '".$userid."';  ");
	$exec = $myquery->query("UPDATE `rm_system_users` SET `drive_id` = NULL WHERE `users_num` = '".$userid."';  ");
	
}
elseif($val == "1") {
	
	//RESET branch in rm_system_driveinfo FIRST----
		$exec = $myquery->query("UPDATE `rm_system_driveinfo` SET `branch` = 0 WHERE `user_id` = '".$userid."';  ");
	//----
	
	//NOW set the branch of the user in rm_system_driveinfo where driveinfo num----
		$exec2 = $myquery->query("UPDATE `rm_system_driveinfo` SET `branch` = '".$branch_user."' WHERE `driveinfo_num` = '".$driveinfo_num."';  ");
	//----
	
	//NOW set the drive id in rm_system_users of the user----
		$exec3 = $myquery->query("UPDATE `rm_system_users` SET `drive_id` = '".$driveid."' WHERE `users_num` = '".$userid."';  ");
	//----
}
else {
	
}

if (!$exec2) {
	echo $userid;
}	
else {
	echo 2;
}	

?>