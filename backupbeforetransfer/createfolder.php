<?php
@ob_start();
@session_start();
?>

<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	  <style>
			.filelistdown{
				display:none;
				}	
			#thistest {
				 text-transform: capitalize;
			}
	  </style>
	
  </head>

  <body>


<?php 


	require_once '../vendor/autoload.php';
	require_once '../../conndb.php';

	$branches = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
			WHERE `branches` = 'Y'");
	$departments = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
			WHERE `branches` = 'N'");
			
		while ($row = $branches->fetch_assoc()) {
			$branches_list[] = $row['gdrive_api_json'];
		}
		
		while ($row = $departments->fetch_assoc()) {
			$department_list[] = $row['gdrive_api_json'];
		}		
		
			$client = new Google_Client();
			$client->setApplicationName('Google Drive API PHP Quickstart');
			$client->setAuthConfig('../json/'.$_SESSION['json'].'.json');
			//('gdrive/json/'.$_SESSION['json'] .'.json');
			$client->setScopes(Google_Service_Drive::DRIVE);
			$client->setSubject($_SESSION['json_email']);
			//($_SESSION['json_email']);
			$client->setAccessType('offline');

//gdrive_createfolder----
			$service = new Google_Service_Drive($GLOBALS['client']);
			$parent_folder_id_link = $_POST['existFolder'];
			@$create_folder_name = $_POST['foldername'];
			if (stripos($create_folder_name, "cfsv2") !== FALSE) {
					$f_name = $_POST['foldername'];
				}
			elseif ($create_folder_name == "branches"){
					$getlist = $branches_list ;
						foreach ($getlist as $kk) {
							$new_name = "from" . $_SESSION['json'] . "to" . $kk;
							@$folder_list = check_folder_exists( $new_name );
							if( count( $folder_list ) == 0 ){
							$service = new Google_Service_Drive( $GLOBALS['client'] );
							$folder = new Google_Service_Drive_DriveFile();
						
							$folder->setName( $new_name );
							$folder->setMimeType('application/vnd.google-apps.folder');
								if( !empty( $parent_folder_id_link ) ){
									$folder->setParents( [ $parent_folder_id_link ] );        
								}
								// dd($file);
								if(empty($new_name)) {
									echo "Please go to create folder form";
								}
									else {
									$result = $service->files->create( $folder ); // here folder is created
								}
							}
					}
			}
			elseif ($create_folder_name == "depts"){
					$getlist = $department_list ;
						foreach ($getlist as $kk) {
							$new_name = "from" . $_SESSION['json'] . "to" . $kk;
							@$folder_list = check_folder_exists( $new_name );
							if( count( $folder_list ) == 0 ){
							$service = new Google_Service_Drive( $GLOBALS['client'] );
							$folder = new Google_Service_Drive_DriveFile();
						
							$folder->setName( $new_name );
							$folder->setMimeType('application/vnd.google-apps.folder');
							if( !empty( $parent_folder_id_link ) ){
								$folder->setParents( [ $parent_folder_id_link ] );        
							}
							// dd($file);
								if(empty($new_name)) {
									echo "Please go to create folder form";
								}
									else {
									$result = $service->files->create( $folder ); // here folder is created
								}
							}
					}
			}
			else {
				$f_name = "from" . $_SESSION['json'] . "to" . $_POST['foldername'] ;
			}
			@$folder_list = check_folder_exists( $f_name );
			if( count( $folder_list ) == 0 ){
				$service = new Google_Service_Drive( $GLOBALS['client'] );
				$folder = new Google_Service_Drive_DriveFile();
			
				$folder->setName( $f_name );
				$folder->setMimeType('application/vnd.google-apps.folder');
				if( !empty( $parent_folder_id_link ) ){
					$folder->setParents( [ $parent_folder_id_link ] );        
				}
				// dd($file);
					if(empty($f_name)) {
						echo "Please go to create folder form";
					}
						else {
						$result = $service->files->create( $folder ); // here folder is created
					}
				}
			// if folder does not exists
			


function check_folder_exists( $folder_name ){
    // This will check folders and sub folders by name
    $service = new Google_Service_Drive($GLOBALS['client']);

	$parent_folder_id_link = $_POST['existFolder'];
	
	if ($parent_folder_id_link == '') {
		$parameters['q'] = "mimeType='application/vnd.google-apps.folder' and 'root' in parents and name='$folder_name' ";
	}
	else {
		$parameters['q'] = "mimeType='application/vnd.google-apps.folder' and '$parent_folder_id_link' in parents and name='$folder_name' ";
	}
    $files = $service->files->listFiles($parameters);

    $op = [];
    foreach( $files as $k => $file ){
        $op[] = $file;
    }

    return $op;
}

//--gdrive_createfolder
?>

</body>
</html>