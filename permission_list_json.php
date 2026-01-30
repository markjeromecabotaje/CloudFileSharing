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
  $client->setAccessType('offline');

  	// New adjustment commonwealth testing
 	if($_SESSION['json_email'] == '1'){
		$client->setSubject('ef-cfsv2@efcfsv2.net');
	}else{
  		$client->setSubject($_SESSION['json_email']);
	}

$service = new Google_Service_Drive($client);
$idfolder = $_POST['folder_id'];
$optParams = array(
  'fields' => '*'
);
@$results = $service->files->get($idfolder, $optParams);
$permissions = $results->getPermissions();


foreach($permissions as $k) {
	
	$displayname = retrieve_name($k['displayName']);
		if($displayname == 'Me' || $displayname == '') {
			$allowed_user = "";
		}
		else {
			$allowed_user = "<i class='ti-user'></i> ".retrieve_name($k['displayName'])."";
		}
	
	
		 $data[] = array(
				"name" => utf8_encode($allowed_user),
				"type" => $k['type'],
				"email" => $k['emailAddress'],
			);	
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







