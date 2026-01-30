<?php
date_default_timezone_set('Asia/Manila');	

	require_once '../../conndb.php';
	include '../../cfs_functions.php';

//$name_cv			= $_POST['name_cv'];
$selected_user		= $_POST['selected_user'];	

//BH,LP,LC,DM,AS,SIGNATORY,TREASURY
$date = new DateTime('now', new DateTimeZone('Asia/Manila'));
$date_now = $date->format('Y-m-d H:i:s');	
$i=0;
			
	while($i<count($_FILES['file']['name'])) {
		
		$file_tmp  = $_FILES["file"]["tmp_name"][$i];
		$file_name = $_FILES["file"]["name"][$i];
		$file_size = $_FILES ["file"] ["size"][$i]; 
		$file_type = $_FILES["file"]["type"];
	
		$path = "memofiles/".$file_name;
		$i++;
		
		$db_check_filename = $myquery->query("SELECT `file_name` FROM `memo_file_info`
										WHERE `file_name` LIKE '%$file_name%' ")->fetch_assoc();
		$exist_file_filename = $db_check_filename['file_name'];
		@$cnt_name = count($exist_file_filename);
		
			if($cnt_name > 0) {
					
				echo "<script> 
						alert('".$file_name." already exist '); 
						window.history.back();
					</script>";
				}
			
			else {
				
			$file_id_random = generateRandomString();
			
			$db_check_fileid = $myquery->query("SELECT `file_id` FROM `memo_file_info`
												WHERE `file_id` = '$file_id_random' ")->fetch_assoc();
			$exist_file_id = $db_check_fileid['file_id'];
			@$cnt = count($exist_file_id);
			
				if($cnt == 0) {
					$file_id_random .=  "";
					$assign_id = $file_id_random;		
				}
				else {
					$file_id_random  .= "fmcef";
					$assign_id = $file_id_random ;
				}
		
			move_uploaded_file($file_tmp, $path); // First upload files to your local machine and the upload them
			
				foreach($selected_user as $k) {
					
				$myquery->query("INSERT INTO `memo_file_info` (`file_id`, `file_name`, `access_level`, `user_group`, `datetime_created`, `size`, `parent_id`) 
									VALUES ('$assign_id', '$file_name', '3', '$k', '$date_now', '$file_size', '7');");			
				}
			$myquery->query("INSERT INTO `memo_file_info` (`file_id`, `file_name`, `access_level`, `user_group`, `datetime_created`, `size`, `parent_id`) 
									VALUES ('$assign_id', '$file_name', '3', '1000', '$date_now', '$file_size', '7');");
			$myquery->query("INSERT INTO `memo_file_info` (`file_id`, `file_name`, `access_level`, `user_group`, `datetime_created`, `size`, `parent_id`) 
									VALUES ('$assign_id', '$file_name', '3', '1005', '$date_now', '$file_size', '7');");	
					echo "<script> 
								alert('".$file_name." Memo Succesfully Uploaded!'); 
								window.history.back();
							</script>";
			}
	
	}
	
	

//$chk_num			= $_POST['chk_num'];
//$amount			= $_POST['amount'];
//$remarks			= $_POST['remarks'];
//$datetime_cv	= date('m/d/Y h:i:s A');	
//$branch			= $_POST['branch'];		
//$added_by			= $_POST['added_by'];		
//$status_branch			= $_POST['status_branch'];		
//$status_treasury			= $_POST['status_treasury'];		
//$status_remarks			= $_POST['status_remarks'];



?>

