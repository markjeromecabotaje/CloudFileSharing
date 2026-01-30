<?php
@ob_start();
@session_start();
?>
	
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Manila');

require __DIR__ . '/gdrive/vendor/autoload.php';

require __DIR__ . '/functions.php';

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken


  // 1. Set up for Google Client   
  $client = new Google_Client();
  $client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setAccessType('offline');

	// New adjustment commonwealth testing
 	if($_SESSION['new_storage'] == '1'){
		$client->setSubject('ef-cfsv2@efcfsv2.net');

		// 2. Intiantiate the Google Service Drive
		$service = new Google_Service_Drive($client);


					// 3. Prepare request parameters
					$optParams = [
						'pageSize' => 10,
						'q' => "mimeType='application/vnd.google-apps.folder' and trashed = false and name= '{$_SESSION['full_name']}'", // only folders
						'fields' => 'files(id, name, modifiedTime, mimeType)'
					];
					@$results = $service->files->listFiles($optParams);

					$folder_id = NULL;

					// 5. Output result
					if (count($results->getFiles()) == 0) {
						// echo "No folders found.";
						$folder_id = null;
					} else {
						foreach ($results->getFiles() as $file) {
							// echo "Folder: " . $file->getName() . " (ID: " . $file->getId() . ")<br>";
							$folder_id = $file->getId();

						}
					}

						foreach( $results as $k => $file ){ 
							// subfolder
							$subParams = [
								'pageSize' => 250,
								'q' => "mimeType='application/vnd.google-apps.folder' and '{$folder_id}' in parents",
								'orderBy' => "name asc",
								'fields' => 'files(id, name), nextPageToken',
							];

							@$sub_files = $service->files->listFiles($subParams);

							
							foreach( $sub_files->getFiles() as $kk => $sub_file_2 ) {	
								$name = folder_rename($sub_file_2->getName(),"to");
								$file_id = $sub_file_2->getId();

									$data["rootfolder_listed"][$kk] = array(
										"id" => $file_id,	
										"name" => $name	

									);	
							} 
						}
						
		echo json_encode($data);

	// End new adjustment commonwealth testing	

	}else{
		$client->setSubject($_SESSION['json_email']);
		$client->setAccessType('offline');
			
		$service = new Google_Service_Drive($GLOBALS['client']);
					$root['pageSize'] = 1;
					// $root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
					//   Adjustment on new storage
					$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";

					$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
					@$rootfolder = $service->files->listFiles($root);
					
						foreach( $rootfolder as $k => $file ){ 
							// subfolder
							$listsubfolders['pageSize'] = 250;
							$listsubfolders['q'] = "mimeType='application/vnd.google-apps.folder' and '{$file['id']}' in parents";
							$listsubfolders['orderBy'] = "name asc";;
							$listsubfolders['fields'] = 'files(id, name), nextPageToken'; 
							@$sub_files = $service->files->listFiles($listsubfolders);
							
							foreach( $sub_files as $kk => $sub_file_2 ) {	
								$name = folder_rename($sub_file_2['name'],"to");
								$file_id = $sub_file_2['id'];

									$data["rootfolder_listed"][$kk] = array(
										"id" => $file_id,	
										"name" => $name	

									);	
							} 
						}
						
		echo json_encode($data);				
						
	}

				
?>
								
								