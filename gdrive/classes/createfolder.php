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

			// Adjustment on new storage
 			if($_SESSION['new_storage'] == '1'){
				$client->setSubject('ef-cfsv2@efcfsv2.net');
			}else{
				$client->setSubject($_SESSION['json_email']);
			}

			//($_SESSION['json_email']);
			$client->setAccessType('offline');
			
 			if($_SESSION['new_storage'] == '1'){
				// New Storage
					//gdrive_createfolder----
					$service = new Google_Service_Drive( $GLOBALS['client'] );
					
					$parent_folder_id_link = $_POST['existFolder'];
					@$create_folder_name = $_POST['foldername'];
					if (stripos($create_folder_name, "cfsv2") !== FALSE) {
							$f_name = $_POST['foldername'];
					}
					elseif ($create_folder_name== "new"){
						
							$create_parent_folder_name = $_SESSION['full_name'];

							// Create parent folder
							$parent_folder = new Google_Service_Drive_DriveFile();
							$parent_folder->setName($create_parent_folder_name);
							$parent_folder->setMimeType('application/vnd.google-apps.folder');
							
							$parent_result = $service->files->create($parent_folder, ['fields' => 'id']);
							$parent_folder_id = $parent_result->id;

							// Create Permission to view all
						    $newPermission = new Google_Service_Drive_Permission();
							$newPermission->setType('anyone');
							$newPermission->setRole('commenter');

							$file_id = $_POST['file_id'];

							$service->permissions->create( $parent_folder_id, $newPermission);

							sleep(5); // optional wait

							// Subfolders
							$array = ['Accounting', 'Cashpo', 'Collection', 'Marketing', 'Operation', 'Timelogs', 'Treasury'];

							$cashpo_array_folder = ['Bank Statement', 'Picture With Client'];

							foreach ($array as $folder_name) {
								$folder = new Google_Service_Drive_DriveFile();
								$folder->setName($folder_name);
								$folder->setMimeType('application/vnd.google-apps.folder');
								$folder->setParents([$parent_folder_id]);

								$result = $service->files->create($folder, ['fields' => 'id, name, parents']);
								$result_folder_id = $result->id;

								// Cashpo Folder
								if($folder_name == 'Cashpo'){
									foreach($cashpo_array_folder as $cashpo_folder_name){
										$cashpo_folder = new Google_Service_Drive_DriveFile();
										$cashpo_folder->setName($cashpo_folder_name);
										$cashpo_folder->setMimeType('application/vnd.google-apps.folder');
										$cashpo_folder->setParents([$result_folder_id]);

										$cashpo_result = $service->files->create($cashpo_folder, ['fields' => 'id, name, parents']);
									}
									
								}

								echo "Created folder: " . $result->name . " (ID: " . $result->id . ", Parent: " . json_encode($result->parents) . ")<br>";

								sleep(3); // optional wait
							}

					}
					else {

						$f_name = $_POST['foldername'];

						// Checking of Parent File
						$create_parent_folder_name = $_SESSION['full_name'];
					}

					// This is the last update as of 08/11/2025
					@$parent_folder_id_list = create_parent_folder_id($create_parent_folder_name);
					// Ends Here the update 08/11
					
					@$folder_list = check_subfolder_exists($parent_folder_id_list, $f_name);

					if( count( $folder_list ) == 0 ){
						$folder = new Google_Service_Drive_DriveFile();
						$folder->setName($f_name);
						$folder->setMimeType('application/vnd.google-apps.folder');

						if(!empty($parent_folder_id_link)){
							$folder->setParents([$parent_folder_id_link]);        													
						} else{
							$folder->setParents([$parent_folder_id_list]);
						}
						
							if(empty($f_name)) {
								echo "Please go to create folder form";
							}
							else {
								$result = $service->files->create($folder); // here folder is created
							}
					}

				// End of new storage
			}else{
					// Creating for old storage
					//gdrive_createfolder----
					$service = new Google_Service_Drive( $GLOBALS['client'] );
					$folder = new Google_Service_Drive_DriveFile();
					
					$parent_folder_id_link = $_POST['existFolder'];
					@$create_folder_name = $_POST['foldername'];
					if (stripos($create_folder_name, "cfsv2") !== FALSE) {
							$f_name = $_POST['foldername'];
						}
					elseif (stripos($create_folder_name) == "branches"){
							$getlist = $branches_list ;
								foreach ($getlist as $kk) {
									$new_name = "from" . $_SESSION['json'] . "to" . $kk;
									@$folder_list = check_folder_exists( $new_name );
									if( count( $folder_list ) == 0 ){
								
								
									$folder->setName( $new_name );
									$folder->setMimeType('application/vnd.google-apps.folder');
										if( !empty( $parent_folder_id_link ) ){
											$folder->setParents( [ $parent_folder_id_link ] );        
										}
									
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
					
						$folder->setName( $f_name );
						$folder->setMimeType('application/vnd.google-apps.folder');
						if( !empty( $parent_folder_id_link ) ){
							$folder->setParents( [ $parent_folder_id_link ] );        
						}
						
							if(empty($f_name)) {
								echo "Please go to create folder form";
							}
							else {
								$result = $service->files->create( $folder ); // here folder is created
							}
					}
			}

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

function check_parent_folder_exists($folder_name, $new_storage){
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

function check_subfolder_exists($parent_file_id, $folder_name){
	// This will check folders and sub folders by name
    $service = new Google_Service_Drive($GLOBALS['client']);

	$parent_folder_id_link = $parent_file_id;
	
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

function create_parent_folder_id($parent_folder_name){

	$service = new Google_Service_Drive($GLOBALS['client']);

	$parent_folder_id = NULL;

	@$check_folder_exists = check_parent_folder_exists($parent_folder_name, 1);


	if(count($check_folder_exists) == 0){
		// Create parent folder
		$parent_folder = new Google_Service_Drive_DriveFile();
		$parent_folder->setName($parent_folder_name);
		$parent_folder->setMimeType('application/vnd.google-apps.folder');
		
		$parent_result = $service->files->create($parent_folder, ['fields' => 'id']);
		$parent_folder_id = $parent_result->id;

		// Create Permission to view all
		$newPermission = new Google_Service_Drive_Permission();
		$newPermission->setType('anyone');
		$newPermission->setRole('commenter');

		$file_id = $_POST['file_id'];

		$service->permissions->create( $parent_folder_id, $newPermission);
	}else{

		// For Checking of Parent Folder
		$parent_folder = new Google_Service_Drive_DriveFile();
		$parent_parameters['q'] = "mimeType='application/vnd.google-apps.folder' and trashed = false and name='$parent_folder_name' ";
		
		$parent_files = $service->files->listFiles($parent_parameters);

		foreach( $parent_files as $pkey => $pfile){
			$parent_folder_id = $pfile->getId();
		}
	}

	return $parent_folder_id;
}

//--gdrive_createfolder
?>

</body>
</html>