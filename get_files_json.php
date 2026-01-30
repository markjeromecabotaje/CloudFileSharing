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

 if($_SESSION['new_storage'] == '1'){
	$client_file = new Google_Client();
	$client_file->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
	$client_file->setApplicationName('Google Drive API PHP Quickstart');
	$client_file->setScopes(Google_Service_Drive::DRIVE);
	$client_file->setSubject('ef-cfsv2@efcfsv2.net');
	$client_file->setAccessType('offline');
		
	$client_file_service = new Google_Service_Drive($client_file);
 }else{
  $client_file = new Google_Client();
  $client_file->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
  $client_file->setApplicationName('Google Drive API PHP Quickstart');
  $client_file->setScopes(Google_Service_Drive::DRIVE);
  $client_file->setSubject($_SESSION['json_email']);
  $client_file->setAccessType('offline');
	
  $client_file_service = new Google_Service_Drive($client_file);
 }
							
	$idfolder = $_POST['folder_id'];//"1C6fB0BbvDu6AVVq7Dw4s9i3ZknmVUgWq";                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
	$parameters2['pageSize'] = 1000;
	$parameters2['orderBy'] = "modifiedTime desc";
	$parameters2['q'] = "mimeType!='application/vnd.google-apps.folder' and '$idfolder' in parents";
	$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink), nextPageToken'; 
	@$sub_files = $client_file_service->files->listFiles($parameters2);

	foreach( $sub_files as $kk => $sub_file ) {
		$source = strtotime( $sub_file['modifiedTime']); date_default_timezone_set('asia/Taipei');
		$file_n = "<i class='ti-files'></i> {$sub_file['name']}";
		$date_upload = date('m-d-Y h:i A ', $source);
		$size = format_Bytes($sub_file['size']);
		$download = "<a href='{$sub_file['webContentLink']}' target='_blank' class='badge badge-success'><h5><i class='ti-download'></i></h5> </a>" ;
		$view = " <a href='{$sub_file['webViewLink']}' target='_blank' class='badge badge-primary'><h5><i class='ti-eye justify-content-center'></i></h5></a>" ;
			$data[] = array(
				"filename" => $file_n,
				"date_upload" => $date_upload,
				"size" => $size,
				"download" => $download,
				"view" => $view
			);							
	}

	if(empty($data)) {  // Gamitin ang $data array para sa pagsusuri
		$data[] = array(
			"filename" => "No Files",
			"date_upload" => "",
			"size" => "",
			"download" => "",
			"view" => ""
		);
	}


echo json_encode($data);				
				
?>







