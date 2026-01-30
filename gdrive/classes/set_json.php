<?php

include '../../conndb.php';
	
unset($_SESSION["json"]);
unset($_SESSION["json_email"]);

$selected_api = $_POST['setjson'];
if(isset($selected_api)) {
$dispRM_users = $myquery->query("Select * From `rm_system_users` T1 
												  LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
														where T1.`users_num` = '$selected_api'");			
	$auth_user = $dispRM_users->fetch_assoc();
			
 $_SESSION['json'] = $auth_user['gdrive_api_json'];
 $_SESSION['json_email'] = $auth_user['gdrive_api_email'];
 $_SESSION['full_name'] = $auth_user['full_name'];
}
			
?>