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
		
		$selected_user = $_POST['emailAddress'];
		
		foreach($selected_user as $k) {
					
				try{
		
				$success = false;
		
				$service = new Google_Service_Drive($GLOBALS['client']);
		
				$newPermission = new Google_Service_Drive_Permission();
				$newPermission->setType( $_POST['type'] );
				$newPermission->setRole( $_POST['role'] );
		
					if( $_POST['type'] == "user" ){
						$newPermission->setEmailAddress( $k );
					}
		
						$file_id = $_POST['file_id'];
			
						$service->permissions->create( $file_id, $newPermission);
		
						$success = true;
			} 
			catch (\Exception $th) {
				$success = false;
				throw $th;
			}		
		}
				
			

?>

</body>
</html>