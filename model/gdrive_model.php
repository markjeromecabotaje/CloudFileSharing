<?php
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
//require __DIR__ . '/google-drive.php'; // include google drive client API
require_once '../../gdrive/vendor/autoload.php';
include '../../conndb.php';



// Functions 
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

   // This checks wheather folder already exists in drive
	$create_folder_name = $_POST['foldername'];	
	$parent_folder_id_link = $_POST['existFolder'];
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