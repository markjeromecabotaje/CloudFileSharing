<?php
@ob_start();
@session_start();

include '../conndb.php';
include '../cfs_functions.php';
include 'mydrive_owned_files_conn.php';

require '../gdrive/vendor/autoload.php';

date_default_timezone_set('Asia/Manila');

	$json_file = array();

	$folder_id = $_POST['folder_id'];
	$sub_files = getOwnedFiles($folder_id);	

foreach( $sub_files as $kk => $sub_file ) {

	$modifiedTime = strtotime( $sub_file['modifiedTime']);
	$date_upload = date('m-d-Y h:i A ', $modifiedTime);
	$subfileName = $sub_file['name'];
	$size = format_Bytes($sub_file['size']);
	$download_link = $sub_file['webContentLink'];
	$view_link = $sub_file['webViewLink'];

	$json_file[] = array(
		'modifiedTime' => $modifiedTime,
		'date_upload' => $date_upload,
		'subfileName' => $subfileName,
		'size' => $size,
		'download_link' => $download_link,
		'view_link' => $view_link
	);

}

	echo json_encode($json_file);	
				
?>







