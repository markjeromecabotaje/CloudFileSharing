<?php 
@ob_start();
@session_start();
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
include 'conndb.php';
include 'cfs_functions.php';


$date_now		= $date->format('Y-m-d H:i:s');

$drive_id	= 	mysqli_real_escape_string($myquery,$_POST['driveid']);
$user_id	= 	$_GET["id"];
$gdrive_api_json	= 	mysqli_real_escape_string($myquery,$_POST['gdriveAPIjson']);
$gdrive_api_email	= 	mysqli_real_escape_string($myquery,$_POST['gdriveAPIemail']);
$gdrive_main_email	= 	mysqli_real_escape_string($myquery,$_POST['gdriveMAINemail']);


$exec = $myquery->query("INSERT INTO `rm_system_driveinfo` SET 
									`drive_id` = '".$drive_id."',
									`user_id` = '".$user_id."',
									`branch` = '0',
									`gdrive_api_json` = '".$gdrive_api_json."',
									`gdrive_api_email` = '".$gdrive_api_email."',
									`gdrive_main_email` = '".$gdrive_main_email."',
									`new_storage` = '1'
												");
										
if(!$exec) {
	echo mysqli_error($myquery);
}
else {
	echo 2;
}
/* } */

?>