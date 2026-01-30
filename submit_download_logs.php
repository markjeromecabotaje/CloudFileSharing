<?php

include 'conndb.php';
/* $result = $myquery->query("SELECT max(`branch_num`) as 'max'  FROM `rm_system_branch`")->fetch_assoc();
	
	echo $result['max']+2;
	
	$idBr = $result['max']+2;
 */

	$url = mysqli_real_escape_string($myquery, $_POST['urlDownload']);

	$insertQ = "INSERT INTO `logs` SET 
						`data` = '$url',
						`datetime` = '$date_now',
						`status` = '1'
							";
						/* WHERE `logs`.`logs_id` = 1;"; */
	
	$myquery->query($insertQ);
											
	/* 	$insertQ = "INSERT INTO `rm_system_users` (`full_name`, `user_code`, `pword`, `department`, `docdate`, `drive_id`, `branch`) 
											VALUES ('$full_name', '$usercode', '123', '$dept', '$docdate', '$driveid', '$branchid');";
											
		$insertQ2 ="INSERT INTO `rm_system_driveinfo` (`drive_id`, `branch`,`gdrive_api_json`, `gdrive_api_email`, `gdrive_main_email`) 
											VALUES ('$driveid', '$branchid', '$json', '$apiemail', '$mainemail');";
		$insertQ3 ="INSERT INTO `rm_system_branch` (`branch_id`, `branch_name`, `address`) 
											VALUES ('$branchid', '$branchname', '$address');";								
					
											
	$myquery->query($insertQ2);
	$myquery->query($insertQ3);
	$myquery->query($insertQ); */
	

													
	
?>