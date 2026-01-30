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



  $client = new Google_Client();
  $client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setSubject($_SESSION['json_email']);
  $client->setAccessType('offline');
	
	$service = new Google_Service_Drive($GLOBALS['client']);
			$root['pageSize'] = 1;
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
				
				
				
				
//		$sql = "SELECT * FROM `rm_system_users` WHERE `docdate` = '$idfolder'";
//$exec = mysqli_query($myquery, $sql);
//
//while ($row = mysqli_fetch_assoc($exec)) {
//    $data[] = array( 
//        "id_folder" => $row['full_name']
//    );
//}
?>










									<?php 						  					  
											?>
								
								