 <?php
 error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
//require __DIR__ . '/google-drive.php'; // include google drive client API
require_once '../vendor/autoload.php';
include '../../conndb.php';
include '../../cfs_functions.php';
session_start();

$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('../json/'.$_SESSION['json'] .'.json');
//('gdrive/json/user3.json');
$client->setScopes(Google_Service_Drive::DRIVE);
$client->setSubject($_SESSION['json_email']);
//('newmultirepository-651@multi-repository.iam.gserviceaccount.com');
$client->setAccessType('offline');
 
 $service = new Google_Service_Drive($GLOBALS['client']);
	$parent_folder_id_link = $_POST['existFolder2'];
    $parameters['q'] = "mimeType='application/vnd.google-apps.folder' and name='$folder_name' and  '$parent_folder_id_link' in parents";
	
	//mimeType='application/vnd.google-apps.folder' and name='$folder_name' and trashed=false";
    $files = $service->files->listFiles($parameters);

    $op = [];
    foreach( $files as $k => $file ){
        $op[] = $file;
    }

    echo $op;
	
	?>