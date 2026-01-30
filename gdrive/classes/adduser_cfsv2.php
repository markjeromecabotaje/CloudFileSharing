<?php

include '../../conndb.php';
$result = $myquery->query("SELECT max(`branch_num`) as 'max'  FROM `rm_system_branch`")->fetch_assoc();

	$idBr = $result['max']+2;

	$full_name = mysqli_real_escape_string($myquery, $_POST['full_name']);
	$dept = "";
	$usercode = mysqli_real_escape_string($myquery, $_POST['usercode']);
	$driveid = mysqli_real_escape_string($myquery, $_POST['driveid']);
	
	$branchid = $idBr;
	$json = mysqli_real_escape_string($myquery, $_POST['json']);
	$apiemail = mysqli_real_escape_string($myquery, $_POST['apiemail']);

	// Old Email
	// $mainemail = "cfs.everfirst@gmail.com";

	// Added Mark Email All new adjusted storage email in this main email
	$mainemail = "ef-cfsv2@efcfsv2.net";

	$branchname = mysqli_real_escape_string($myquery, $_POST['branchname']);
	$address = mysqli_real_escape_string($myquery, $_POST['address']);
	$docdate = date("Y-m-d");	
	
	$insertQ = "INSERT INTO `rm_system_users` (`full_name`, `user_code`, `pword`, `department`, `docdate`, `drive_id`, `branch`) 
											VALUES ('$full_name', '$usercode', '123', '$dept', '$docdate', '$driveid', '$branchid');";
													
	$insert4 = $myquery->query($insertQ);

	$last_user_created_query = $myquery->query("SELECT users_num FROM `rm_system_users` ORDER BY users_num DESC LIMIT 1")->fetch_assoc();

	$last_user = $last_user_created_query['users_num'];

	$insertQ2 ="INSERT INTO `rm_system_driveinfo` (`drive_id`, `branch`,`gdrive_api_json`, `gdrive_api_email`, `gdrive_main_email`,`new_storage`,`user_id`) 
											VALUES ('$driveid', '$branchid', '$json', '$apiemail', '$mainemail', '1', '$last_user');";

	$insertQ3 ="INSERT INTO `rm_system_branch` (`branch_id`, `branch_name`, `address`) 
											VALUES ('$branchid', '$branchname', '$address');";	

	$insert2 = $myquery->query($insertQ2);
	$insert3 = $myquery->query($insertQ3);
	
	
	if(!$insert2 && !$insert3 && !$insert4) {
		echo 1;
	}
	
	else {
		echo 2;
	}
												
?>