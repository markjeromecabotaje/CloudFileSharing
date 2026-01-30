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
			$parent_folder_id_link = $_POST['existFolder2'];
			@$create_folder_name = $_POST['foldername'];	
			if($create_folder_name == "1"){
				$f_name = array("Cash Referral - Date - Docs Requirements","Bus. Permit - Year - Docs. of Bus. Permit and License","Bank Record For Reenforcement","Contract of Lease","Monitoring Series - DSB","Monitoring Series - PCRF","Monitoring Series - SR");
					create_multiple_folders($f_name);
			}
			elseif($create_folder_name == "2"){
				$f_name = array("Authorization - Cheque Change","Borrowed ATM","COL SUM","Release Paper Yellow Copy","Temporary Receipt");
					create_multiple_folders($f_name);
			}
			elseif($create_folder_name == "3"){
				$f_name = array("New Client Listing");
					create_multiple_folders($f_name);
				
			}
			elseif($create_folder_name == "4"){
				$f_name = array("Loan Releases","Picture - DSB with_pensioner","Reports");
					create_multiple_folders($f_name);
			}
			elseif($create_folder_name == "5"){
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

</body>
</html>