<?php
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
session_start();
//require __DIR__ . '/google-drive.php'; // include google drive client API
require_once '../vendor/autoload.php';
include '../../conndb.php';
include '../../cfs_functions.php';
include '../../model/gdrive_model.php';


$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('../json/'.$_SESSION['json'] .'.json');
$client->setScopes(Google_Service_Drive::DRIVE);

	// Adjustment on new file
 	if($_SESSION['new_storage'] == '1'){
		$client->setSubject('ef-cfsv2@efcfsv2.net');
	}else{
		$client->setSubject($_SESSION['json_email']);
	}

$client->setAccessType('offline');

//------------------- check if per date folder exist -----------------------
	$date = new DateTime('now', new DateTimeZone('Asia/Manila'));
	$date_now = $date->format('m/d/Y');	
	$i=0;


	while($i<count($_FILES['file']['name'])) {
		
	$file_tmp  = $_FILES["file"]["tmp_name"][$i];
	$file_name = $_FILES["file"]["name"][$i];
	$file_type = $_FILES["file"]["type"];

	$path = "uploads/".$file_name;

	

	move_uploaded_file($file_tmp, $path); // First upload files to your local machine and the upload them
	$i++;
	$folder_id = create_folder2( $date_now ); // Create a folder in google drive

	$success = insert_file_to_drive( $path , $file_name, $folder_id); //$success = insert_file_to_drive( $path , $file_name, $folder_id); // THis function will push file to drive to folder per date
		
	}

		


	//Insert notification 
	$service = new Google_Service_Drive($GLOBALS['client']);
		
	$folder_id2 = $_POST['existFolder'];  
	$custom_fname = $_POST['custom_fname'];  
	$root_fname = $_POST['root_fname'];  
	@$results = $service->files->get($folder_id2);
	$brName = $results->getname();			
	$parameters['fields'] = "permissions";

	// Call the endpoint 
	$permissions = $service->permissions->listPermissions($folder_id2, $parameters);
		foreach ($permissions->getPermissions() as $permission){

			$to_id = $permission['emailAddress'];
			
			$rename_msg_email = retrieve_name($to_id);
			
			if ($rename_msg_email == "Me" || $rename_msg_email == "")
			{
				$rename_email = null;
			}
			else {
				$rename_email = $rename_msg_email;
			}
			$concat_email[] = $rename_email;

			if($to_id == $_SESSION['json_email']) {
					$owner = "Y";
			}
			else {
					$owner = "N";
			}
			$current_User = mysqli_real_escape_string($myquery, $_POST["current_User"]);
			$date = date('Y-m-d');
			$timeupload = date('H:i:s');
			$countupload = count($_FILES['file']['name']);
			$full_date = $date . " " . $timeupload;
				
			$myquery->query("INSERT INTO `rm_system_notify` (`from_user`, `to_user`,`permit_owner`, `date_time`, `notify_status`,`time_upload`,`count`,`full_date`,`folder_name`,`file_id`,`root_fname`,`custom_fname`) 
					VALUES ('$current_User', '$to_id','$owner', '$date', '0\r\n','$timeupload','$countupload','$full_date','$brName','$folder_id2','$root_fname','$custom_fname');");
			$myquery->query("delete from `rm_system_notify` where `to_user` IS NULL OR `to_user`=''");
			
		}
		
		$files2 = glob('uploads/*'); // get all file names
						foreach($files2 as $file){ // iterate files
						if(is_file($file)) {
							unlink($file); // delete file
						}
					}
		
		$push_two = implode(", ", array_filter($concat_email));
		echo "Succesfully Uploaded <br> ".$countupload." files and shared with : ". $push_two."";
			
// }

?>
