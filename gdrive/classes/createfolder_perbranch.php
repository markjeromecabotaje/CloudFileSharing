<?php
@ob_start();
@session_start();
?>


<?php 


	require_once '../vendor/autoload.php';
	require_once '../../conndb.php';


			$client = new Google_Client();
			$client->setApplicationName('Google Drive API PHP Quickstart');
			$client->setAuthConfig('../json/'.$_SESSION['json'].'.json');
			$client->setScopes(Google_Service_Drive::DRIVE);

			// Adjustment on new storage
			if($_SESSION['new_storage'] == '1'){
				$client->setSubject('ef-cfsv2@efcfsv2.net');
			}else{
				$client->setSubject($_SESSION['json_email']);
			}

			$client->setAccessType('offline');

//gdrive_createfolder----
			$service = new Google_Service_Drive($client);
			$parent_folder_id_link = $_POST['existFolder2'];
			@$create_folder_name = $_POST['foldername'];	

			if($_SESSION['new_storage'] == '1'){

					// $parentParams = [
					// 	'pageSize' => 300,
					// 	'q' => "mimeType='application/vnd.google-apps.folder' and trashed = false and name = '{$_SESSION['full_name']}'",
					// 	'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
					// ];

					// // Fetch all the folder details
					// @$parentFiles = $service->files->listFiles($parentParams);

					// // Intiantiate of folder id
					// $parent_folder_id = NULL;

					// // Check if there's a folder
					// if(count($parentFiles->getFiles()) == 0){
					// 	$parent_folder_id = NULL;
					// }else{
					// 	foreach($parentFiles->getFiles() as $parentfile){
					// 		// Storing of folder id
					// 		$parent_folder_id = $parentfile->getId();
					// 	}
					// }

					// echo $parent_folder_id;

					// return ;

					$folder = new Google_Service_Drive_DriveFile();
					$folder->setName( $create_folder_name );
					$folder->setMimeType('application/vnd.google-apps.folder');
					$folder->setParents([$parent_folder_id_link]);
					$result = $service->files->create($folder, ['fields' => 'id, name, parents']);

			}else{
				if($create_folder_name == "acctg_folders"){
				$f_name = array("Cash Referral - Date - Docs Requirements","Bus. Permit - Year - Docs. of Bus. Permit and License","Bank Record For Reenforcement","Contract of Lease","Monitoring Series - DSB","Monitoring Series - PCRF","Monitoring Series - SR");
					create_multiple_folders($f_name);
				}
				elseif($create_folder_name == "collection_folders"){
					$f_name = array("Authorization - Cheque Change","Borrowed ATM","COL SUM","Release Paper Yellow Copy","Temporary Receipt");
						create_multiple_folders($f_name);
				}
				elseif($create_folder_name == "marketing_folders"){
					$f_name = array("New Client Listing");
						create_multiple_folders($f_name);
					
				}
				elseif($create_folder_name == "operation_folders"){
					$f_name = array("Loan Releases","Picture - DSB with_pensioner","Reports");
						create_multiple_folders($f_name);
				}
				elseif($create_folder_name == "treasury_folders"){
					$f_name = array("Cash Position","Picture - Cheque Change (CV and Cheque and ID -with_customer)","Picture - Loan Release (CV and Cheque and ID - with_Customer)");
						create_multiple_folders($f_name);
				}
				else {
					@$folder_list = check_folder_exists( $create_folder_name );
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
						if(empty($create_folder_name)) {
							echo "Please go to create folder form";
						}
						else {
							$result = $service->files->create( $folder ); // here folder is created
						}
					}
				}
			}

			
			
			

function create_multiple_folders( $folder_name ){
	
	$parent_folder_id_link = $_POST['existFolder2'];
	
	foreach($folder_name as $k){
	
		@$folder_list = check_folder_exists( $k );
		// if folder does not exists
		if( count( $folder_list ) == 0 ){
				$service = new Google_Service_Drive( $GLOBALS['client'] );
				$folder = new Google_Service_Drive_DriveFile();
			
				$folder->setName( $k );
				$folder->setMimeType('application/vnd.google-apps.folder');
				if( !empty( $parent_folder_id_link ) ){
					$folder->setParents( [ $parent_folder_id_link ] );        
				}
				// dd($file);
		if(empty($k)) {
			echo "Please go to create folder form";
		}
			else {
			$result = $service->files->create( $folder ); // here folder is created
			}
		}
	}
}

function check_folder_exists( $folder_name ){
    // This will check folders and sub folders by name
    $service = new Google_Service_Drive($GLOBALS['client']);
	$parent_folder_id_link = $_POST['existFolder2'];

    $parameters['q'] = "mimeType='application/vnd.google-apps.folder' and name='$folder_name' and '$parent_folder_id_link' in parents";
    $files = $service->files->listFiles($parameters);

    $op = [];
    foreach( $files as $k => $file ){
        $op[] = $file;
    }

    return $op;
}



//--gdrive_createfolder
?>

