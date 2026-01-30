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

$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
$client->setScopes(Google_Service_Drive::DRIVE);
$client->setSubject($_SESSION['json_email']);
$client->setAccessType('offline');
	

$service = new Google_Service_Drive($GLOBALS['client']);

$parameters['pageSize'] = 250;
$parameters['q'] = " '$get_folders_by_email' in owners and name contains 'from' and mimeType='application/vnd.google-apps.folder'"; 
//"mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false";
$parameters['fields'] = 'files(id, name,modifiedTime,owners), nextPageToken';
//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
	
@$files = $service->files->listFiles($parameters);

/* $sqlViewOldStorage = "SELECT * FROM `rm_system_driveinfo` WHERE branch = 0 and user_id = '".$uid."' ORDER BY `rm_system_driveinfo`.`drive_id` ASC";
$qsqlViewOldStorage = $myquery->query($sqlViewOldStorage);

while($rowsqlViewOldStorage = $qsqlViewOldStorage->fetch_assoc() ){
	
	$storageName = $rowsqlViewOldStorage['description'] ?: $rowsqlViewOldStorage['gdrive_api_json'];
	echo " <tr>
					<td><large><i class='ti-save-alt'></i></large>
						";

					echo "<a href='rmsystems.php?shared&&gdrive_email=".$rowsqlViewOldStorage['gdrive_api_email']."'>";
			
					echo "&nbsp&nbsp" . $storageName ."&nbsp&nbsp<span class='badge badge-danger'>STORAGE</span>";
						
					echo "</a>
					
					</td>
					<td> ".$rowsqlViewOldStorage['description']."</td>"; ; 
} */

foreach( $files as $k => $file ){
echo " <tr>
				<td><large><i class='ti-folder'></i></large>
					";
	$forlinkowners = $file['owners'];
			foreach ($forlinkowners as $pp => $getowner2){
				
				echo "<a href='rmsystems.php?shared&&uid=".$uid."&&id=".$file['id']."&&foldername=".$file['name']."&&email=".$getowner2['emailAddress']."'>";
		
				echo folder_rename($file['name'],"to") . "&nbsp&nbsp<span class='badge badge-primary'>link</span>";
					
				echo "</a></td>
				
				
				
				<td><i class='ti-crown'></i>&nbsp&nbsp".retrieve_name($getowner2['emailAddress'])."</td>"; 
				}
					echo "</tr>	";
				}
?>
	
	
<!--								</tr>
<!--							</tbody>
<!--						</table>
<!--					</div>
<!--				</div>
<!--		</div> 

 -->


 


<?php
//try {
            //    // subfiles
			//	$parameters2['q'] = "'{$file['id']}' in parents";
			//	$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
            //    $sub_files = $service->files->listFiles($parameters2);
            //    echo "<ul>";
            //    foreach( $sub_files as $kk => $sub_file ) {
            //        echo "<li> {$sub_file['name']} - --- {$sub_file['id']} --- {$sub_file['webContentLink']}  ---- ". $sub_file['mimeType'] ." </li>";
			//		
			//		//try {
			//		//		// subfiles
			//		//		$subfiles_2['q'] = "'{$sub_file['id']}' in parents";
			//		//		$subfiles_2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
			//		//		$sub_files_two_2 = $service->files->listFiles($subfiles_2);
			//		//		echo "<ul>";
			//		//		foreach( $sub_files_two_2 as $uu => $sub_file_2 ) {
			//		//			echo "<li> {$sub_file_2['name']} - {$sub_file_2['id']}  ---- ". $sub_file_2['mimeType'] ." </li>";
			//		//		}
			//		//		echo "</ul>";
			//		//	} 
			//		//catch (\Throwable $th) {
			//		//	// dd($th);
			//		//	}
            //    }
            //    echo "</ul>";
			//	
            //} 
			//
			//catch (\Throwable $th) {
            //    // dd($th);
            //}
			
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