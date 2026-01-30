<?php
@ob_start();
@session_start();
error_reporting(E_ERROR | E_PARSE);
include 'conndb.php';	
include 'cfs_functions.php';	
require __DIR__ . '/gdrive/vendor/autoload.php';

require __DIR__ . '/functions.php';
date_default_timezone_set('Asia/Taipei');	

$num = 0;
if(isset($_GET["subtimelogs_table"])){
	
	$listEmailFilesUploaded = array();
	$filess = array();
	
		$fromdate = $_GET["datefrom"];
		$todate = $_GET["dateto"];
		//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
		$from_converted = date("c", strtotime($fromdate . " 00:00:00"));
		$to_converted = date("c", strtotime($todate . " 23:59:59"));
		  $client = new Google_Client();
		  $client->setApplicationName('Google Drive API PHP Quickstart');
		  $client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
		  $client->setScopes(Google_Service_Drive::DRIVE);
		  $client->setSubject($_SESSION['json_email']);
		  $client->setAccessType('offline');

	/* echo $converted; */
		$service = new Google_Service_Drive($GLOBALS['client']);
									
					$getName = $_POST['searchName'];
					$parameters2['pageSize'] = 500;
					$parameters2['orderBy'] = "modifiedTime desc";
					$parameters2['q'] = "fullText contains '.log' and modifiedTime >= '".$from_converted."' and modifiedTime <= '".$to_converted."'  and mimeType='text/plain' ";
					$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink,owners), nextPageToken'; 
					$sub_files = $service->files->listFiles($parameters2);
					
					
						foreach( $sub_files as $kk => $sub_file ) {
							/* $source = strtotime( $sub_file['modifiedTime']); date_default_timezone_set('asia/Taipei'); */
							$owners = $sub_file['owners'];
									foreach ($owners as $pp => $getowner){
										array_push($listEmailFilesUploaded, $getowner['emailAddress'] );

									}
									
									array_push($filess, $sub_file['webContentLink'] );
							
						}
	
	/* print_r($filess) ;
	echo  "</br></br>";
	print_r($listEmailFilesUploaded); */
	
	$sql = "SELECT * FROM `rm_system_branch` t1
	LEFT JOIN rm_system_users t2 ON t1.branch_id = t2.branch
	LEFT JOIN rm_system_driveinfo t3 on t2.drive_id = t3.drive_id
	WHERE t1.branches = 'Y'
	ORDER BY t1.`branch_num` ASC";
	$query = $myquery->query($sql);									

	while($row = $query->fetch_assoc()){
				$num++;
				$branch_id = $row["branch_id"];
				$branch_name = utf8_encode($row["branch_name"]);
				$email = $row["gdrive_api_email"];
				if(in_array($email, $listEmailFilesUploaded )) {
						$status = "Yes";
				}
				else {
						$status = "No";
				}
				
				$_fileUploaded = "";
				if (@in_array($email, $listEmailFilesUploaded)) {
					$key = array_search($email, $listEmailFilesUploaded); 
					
					$_fileUploaded = $filess[$key];
				}
				
				$fileUploaded = "";
				if($_fileUploaded !== "") {
						$fileUploaded = "<input class='form-check-input mx-5 selectedFile' type='checkbox' name='fileLink[]' value='$_fileUploaded' id='selected_po'>" 
						. 
						'<a href="'.$_fileUploaded.'" target="_blank" class="badge badge-success"><h5><i class="ti-download"></i></h5> </a>';
						
				}
				
				
				$view = "";
				
				$logSql = "SELECT * FROM `logs` where data = '".$_fileUploaded."' and status = 1";
				$fetchLogs = $myquery->query($logSql)->fetch_assoc();	
				$dateLogs = "";
				if(!empty($fetchLogs["datetime"])) {
							$dateLogs = $fetchLogs["datetime"];
				}
		
					$dateLogs = $fetchLogs["datetime"];
				$downloaded = $dateLogs;
			/* 	$idBr = $max_res_id['max']+1;
				$docnum = "REF-000" . $idBr; */
				$logs = google_drive_logs($email);
				$data[] = array( 
					"num" => $num,
					"branch_id" => $branch_id,
					"email" => $email,
					"branch_name" => $branch_name,
					"status" => $status,
					"logs" => $logs,
					"fileUploaded" => $fileUploaded,
					"view" => $view,
					"downloaded" => $downloaded,
					);
			}	
			echo json_encode($data);
			/* print_r($listEmailFilesUploaded); */
			
}				
	
if(isset($_GET["drive_info_table"])) {
	
	$data = array();
	/* $getID = $_GET["code"]; */
	$_num = 0;
	$userid = $_GET["userid"];
	
	$sql = "SELECT * FROM `rm_system_driveinfo` 
						WHERE user_id = '".$userid."'
						ORDER BY `drive_id` ASC";
	$branch_user = retrieve_userdata($userid,"branch");
	$exec = mysqli_query($myquery, $sql);
	while($fetch = $exec->fetch_assoc()){
			$num++;
			$driveinfo_num 		 	= utf8_encode($fetch["driveinfo_num"]);
			$driveid 		 	= utf8_encode($fetch["drive_id"]);
			$gdriveapijson 		= utf8_encode($fetch["gdrive_api_json"]);
			$gdriveapiemail 	= utf8_encode($fetch["gdrive_api_email"]);
			$gdrivemainemail	= utf8_encode($fetch["gdrive_main_email"]);
			$branch	= utf8_encode($fetch["branch"]);
			$new_storage = utf8_encode($fetch["new_storage"]);
			
			$default = "";
			if($branch !== '0') {
				$default = "checked";
			}
			
			$action	 			= '	<div class="switch_box box_1">
										<input type="checkbox" data-id="'.$userid.'" data-branch="'.$branch_user.'" data-driveinfo_num="'.$driveinfo_num.'" data-driveid="'.$driveid.'" data-new_storage="'.$new_storage.'" '.$default.' style="font-size:15px;" class="driveinfo_default_btn switch_1">
									</div>';
						
				$data[] = array( 
					"num" 		=> $num,
					"driveid" 	=> $driveid,
					"gdriveapijson" 		=> $gdriveapijson,
					"gdriveapiemail" 	=> $gdriveapiemail,
					"gdrivemainemail" 	=> $gdrivemainemail,
					"action" 		=> $action	
					);
	}	
			echo json_encode($data);
}

if(isset($_GET["current_active_storage_shared"])) {
	
	$data = array();
	/* $getID = $_GET["code"]; */
	$_num = 0;
	$userid = $_GET["userid"];
	@$user_drive_id = $_GET["drive_id"];
	@$gdrive_email = $_GET["gdrive_email"];
	
	// $sql = "SELECT * FROM `rm_system_driveinfo` 
	// 					WHERE user_id = '".$userid."'
	// 					ORDER BY `drive_id` ASC";
	// Added by Mark
	$sql = "SELECT *, drive.drive_id AS d_drive_id
			FROM `rm_system_driveinfo` drive
			LEFT JOIN rm_system_users user ON drive.user_id = user.users_num
			WHERE drive.user_id = '".$userid."'
			ORDER BY drive.drive_id ASC";


	$branch_user = retrieve_userdata($userid,"branch");
	$exec = mysqli_query($myquery, $sql);
	while($fetch = $exec->fetch_assoc()){
			$num++;
			$driveinfo_num 		 	= utf8_encode($fetch["driveinfo_num"]);
			$driveid 		 	= "STORAGE " . $num;
			$gdriveapijson 		= utf8_encode($fetch["gdrive_api_json"]);
			$gdriveapiemail 	= utf8_encode($fetch["gdrive_api_email"]);
			$gdrivemainemail	= utf8_encode($fetch["gdrive_main_email"]);
			$branch	= utf8_encode($fetch["branch"]);
			$new_storage = utf8_encode($fetch["new_storage"]);
			$full_name = utf8_encode($fetch["full_name"]);
			$fetch_drive_id = utf8_encode($fetch["d_drive_id"]);
			
			$default = "";

			if($new_storage != $_SESSION['new_storage']){
				$default = 'disabled';

				$action	= '';
			}else{
				if($gdrive_email == $gdriveapiemail || $user_drive_id == $fetch_drive_id) {
					$default = "checked";
				}	

				$action	 			= '	<div class="switch_box box_1 text-center">
							<input type="checkbox" data-id="'.$userid.'" data-gdriveemail="'.$gdriveapiemail.'" data-branch="'.$branch_user.'" data-driveinfo_num="'.$driveinfo_num.'" data-driveid="'.$driveid.'" data-user_drive_id="'.$fetch_drive_id.'" data-full_name="'.$full_name.'" data-new_storage="'.$new_storage.'" '.$default.' style="font-size:15px;" class="current_active_storage_shared_btn switch_1">
						</div>';
			}

			$display_new_storage = NULL;

			if($new_storage == '1'){
				$display_new_storage = '<div class="text-center">
											<h4 class="font-weight-bold">Yes<h4>
										</div>';
			}else{
				$display_new_storage = '<div class="text-center">
											<h4 class="font-weight-bold">No<h4>
										</div>';
			}
						
			$data[] = array( 
				"num" 		=> $num,
				"driveid" 	=> $driveid,
				"gdriveapijson" 		=> $gdriveapijson,
				"gdriveapiemail" 	=> $gdriveapiemail,
				"gdrivemainemail" 	=> $gdrivemainemail,
				"action" 		=> $action,
				"new_storage" => $display_new_storage,
				);
	}	
			echo json_encode($data);
}




?>


