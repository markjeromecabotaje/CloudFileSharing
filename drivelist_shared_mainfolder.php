<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	  <style>
			.filelistdown{
				display:none;
				}	
			
	  </style>
	
  </head>

  <body>
  

<?php

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken

$get_folders_by_email = $_GET['gdrive_email'];
@$uid = $_GET['uid'];
$new_storage = $_GET['new_storage'];

$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
$client->setScopes(Google_Service_Drive::DRIVE);
$client->setAccessType('offline');

	// New adjustment commonwealth testing
	if($new_storage == '1'){
		$client->setSubject('ef-cfsv2@efcfsv2.net');
	}else{
		$client->setSubject($_SESSION['json_email']);
	}
	
$service = new Google_Service_Drive($GLOBALS['client']);

	// New adjustment commonwealth testing
	if($new_storage == '1'){

		// Set A parameter for the parent folder
		$parentParams = [
			'pageSize' => 10,
			'q' => "mimeType='application/vnd.google-apps.folder' and trashed = false and name = '{$_GET['full_name']}'",
			'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
		];

		// Fetch all the folder details
		@$parentFiles = $service->files->listFiles($parentParams);

		// Intiantiate of folder id
		$parent_folder_id = NULL;

		// Check if there's a folder
		if(count($parentFiles->getFiles()) == 0){
			$parent_folder_id = NULL;
		}else{
			foreach($parentFiles->getFiles() as $parentfile){
				// Storing of folder id
				$parent_folder_id = $parentfile->getId();
			}
		}

		// Set A Parameter for the inside folder of parent folder
		$optParams = [
			'pageSize' => 250,
			'q' => "mimeType='application/vnd.google-apps.folder' and trashed = false and '{$parent_folder_id}' in parents",
			'orderBy' => 'name asc',
			'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
		];

		// Fetch all the sub folder details
		@$files = $service->files->listFiles($optParams);

		// Check if there's a folder
		if(count($files->getFiles()) != 0){
			// Fetching of all Folder of subfolder
			foreach($files->getFiles() as $file){

				// echo $file->getId() . '<br>' .$file->getName();

				// Displaying of Folder in the table
				echo " <tr>
							<td><large><i class='ti-folder'></i></large>
								<a href='rmsystems.php?shared&&uid=".$uid."&&id=".$file['id']."&&foldername=".$file['name']."
								&&drive_id=".$_GET['drive_id']."&&full_name=".$_GET['full_name']."&&new_storage=".$_GET['new_storage']."'>
								". folder_rename($file['name'],'to') . "&nbsp&nbsp<span class='badge badge-primary'>link</span>
							<td>
						<tr>";
			}
		}

	} // For the old Drive access
	else{
		$optParams = [
			'pageSize' => 250,
			'q' => "'$get_folders_by_email' in owners and name contains 'from' and mimeType='application/vnd.google-apps.folder'",
			'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
		];

		@$files = $service->files->listFiles($optParams);

		foreach( $files as $k => $file ){
		echo " <tr>
						<td><large><i class='ti-folder'></i></large>
							";
			$forlinkowners = $file['owners'];

					foreach ($forlinkowners as $pp => $getowner2){
						
						echo "<a href='rmsystems.php?shared&&uid=".$uid."&&id=".$file['id']."&&foldername=".$file['name']."&&email=".$getowner2['emailAddress']."&&full_name=".$_GET['full_name']."'>";
				
						echo folder_rename($file['name'],"to") . "&nbsp&nbsp<span class='badge badge-primary'>link</span>";
							
						echo "</a></td>
						
						<td><i class='ti-crown'></i>&nbsp&nbsp".retrieve_name($getowner2['emailAddress'])."</td>"; 
					}
							echo "</tr>	";
		}
	}






?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<script>
$("#example").dataTable();
</script>


<script>
[].slice.call(document.querySelectorAll('.toggleDetails')).forEach(function(e){e.onclick = function(){
	this.parentElement.querySelector('.details').classList.toggle('filelistdown')
}})


</script>


</body>
</html>