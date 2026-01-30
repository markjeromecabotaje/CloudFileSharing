<?php
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
//require __DIR__ . '/google-drive.php'; // include google drive client API
require_once '../vendor/autoload.php';
include '../../conndb.php';
include '../../cfs_functions.php';
session_start();

$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('../json/'.$_SESSION['json'] .'.json');
//('gdrive/json/user3.json');
$client->setScopes(Google_Service_Drive::DRIVE);

if($_SESSION['new_storage'] == '1'){
	$client->setSubject('ef-cfsv2@efcfsv2.net');
}else{
	$client->setSubject($_SESSION['json_email']);
}


//('newmultirepository-651@multi-repository.iam.gserviceaccount.com');
$client->setAccessType('offline');


   	
//------------------- check if per date folder exist -----------------------

if(isset($_POST["submit"])) {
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
			$folder_id = $_POST['existFolder']; // Create a folder in google drive
			
			$success = insert_file_to_drive( $path , $file_name, $folder_id); //$success = insert_file_to_drive( $path , $file_name, $folder_id); // THis function will push file to drive to folder per date
				
			}
			
			//Insert notification via user_code. When foldername = to user_code
			$service = new Google_Service_Drive($GLOBALS['client']);
				
			$folder_id2 = $_POST['existFolder']; 
			$custom_fname = $_POST['custom_fname'];  
			$current_folder_id = $_POST['current_folder_id'];  
			$root_fname = $_POST['root_fname'];  
			@$results = $service->files->get($folder_id2);
			$brName = $results->getname();				
			$parameters['fields'] = "permissions";
				// Call the endpoint 
				$permissions = $service->permissions->listPermissions($folder_id2, $parameters);
					foreach ($permissions->getPermissions() as $permission){
						$to_id = $permission['emailAddress'];
						
						$rename_msg_email = retrieve_name($to_id);
						$concat_email[] = $rename_msg_email;
						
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
								VALUES ('$current_User', '$to_id','$owner', '$date', '0\r\n','$timeupload','$countupload','$full_date','$brName','$current_folder_id','$root_fname','$custom_fname');");
						$myquery->query("delete from `rm_system_notify` where `to_user` IS NULL OR `to_user`=''");

					}
					$files2 = glob('uploads/*'); // get all file names
									foreach($files2 as $file){ // iterate files
									if(is_file($file)) {
										unlink($file); // delete file
									}
								}
					
					$push_two = implode(", ", $concat_email);
					echo "<script> 
									alert('Succesfully Uploaded ".$countupload." files and shared with : ". $push_two."'); 
									window.history.back();
								</script>";	
				/* 	echo "Succesfully Uploaded ".$countupload." files and shared with : ". $push_two.""; */
			
}

function check_folder_exists2( $folder_name ){
    // This will check folders and sub folders by name
    $service = new Google_Service_Drive($GLOBALS['client']);
	$parent_folder_id_link = $_POST['existFolder'];
    $parameters['q'] = "mimeType='application/vnd.google-apps.folder' and name='$folder_name' and  '$parent_folder_id_link' in parents";
	
	//mimeType='application/vnd.google-apps.folder' and name='$folder_name' and trashed=false";
    $files = $service->files->listFiles($parameters);

    $op = [];
    foreach( $files as $k => $file ){
        $op[] = $file;
    }

    return $op;
}

	
// ------------------ create per date folder function --------------------------

function create_folder2( $folder_name ){


			$create_folder_name = $_POST['foldername'];	
			$parent_folder_id_link = $_POST['existFolder'];
		// This checks wheather folder already exists in drive
			$folder_list = check_folder_exists2( $create_folder_name );
			// if folder does not exists
			if( count( $folder_list ) == 0 ){
				$service = new Google_Service_Drive( $GLOBALS['client'] );
				$folder = new Google_Service_Drive_DriveFile();
			
				$folder->setName( $create_folder_name );
				$folder->setMimeType('application/vnd.google-apps.folder');
				if( !empty( $parent_folder_id_link ) ){
					$folder->setParents( [ $parent_folder_id_link ] );        
				}
				// dd($file);
			
				$result = $service->files->create( $folder ); // here folder is created
			
				$folder_id_2 = null;
				
				if( isset( $result['id'] ) && !empty( $result['id'] ) ){
					$folder_id_2 = $result['id'];
				}
			
				return $folder_id_2;
			}
		
			return $folder_list[0]['id'];   
		}
		
function insert_file_to_drive( $file_path, $file_name, $parent_file_id = null ){
    $service = new Google_Service_Drive( $GLOBALS['client'] );
    $file = new Google_Service_Drive_DriveFile();

    $file->setName( $file_name ); // sets your file name here

    if( !empty( $parent_file_id ) ){
        $file->setParents( [ $parent_file_id ] );  // If you want to upload the file inside a sub folder than you must pass its parent ID   
    }
    // dd($file);

    $result = $service->files->create(
        $file,
        array(
          'data' => file_get_contents($file_path),
          'mimeType' => 'application/octet-stream',
        )
    );

    // dd($result);

    $is_success = false;
    
    if( isset( $result['name'] ) && !empty( $result['name'] ) ){
        $is_success = true;
    }

    return $is_success;
}


function retrieve_name_uploadto($api_email) {
	
		include '../../conndb.php';	
		@session_start();
		
		$db_search = $myquery->query("SELECT * FROM `rm_system_users` T1 LEFT JOIN `rm_system_driveinfo` T2 
		ON T1.drive_id=T2.drive_id 
		WHERE `gdrive_api_email` = '$api_email'  ")->fetch_assoc();
		$found_DB = $db_search['user_code'];
		$cur_email = $_SESSION['json_email']; 

		return $found_DB;
		 
			
}


?>
