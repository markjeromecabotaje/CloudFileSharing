
<div class="row">
	<div class="col-lg-5">
		<div class="card">
			<div class="card-header">
				<h4 class='p-3 rounded' style='background-color:lightsalmon; color:white;'><strong>Click the name of the branch to see their shared folders & files. </strong></h3>
			
			</div>
			<div class="card-block table-border-style p-3">
				<div class="table-responsive">
					<table class="table table-striped" id="example" style="width:100%;">
						 <thead class="thead-light">
							<tr>
									<th style="width:5%;">Branch/Department List</th>
							</tr>
								</thead>
								<tbody>	
																
<?php

$api_email = $_SESSION['json_email'];
//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
$db_search = $myquery->query("SELECT * FROM `rm_system_users` T1 
					LEFT JOIN `rm_system_driveinfo` T2 ON T1.drive_id=T2.drive_id 
					LEFT JOIN `rm_system_branch` T3 ON T2.branch = T3.branch_id
					WHERE `gdrive_api_email` = '$api_email'  ")->fetch_assoc();
					$found_DB = $db_search['branches'];
					
		/* if ($_SESSION['cfsv2_id'] !== '52' ) {
			$exec = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch WHERE `branches` != '$found_DB'");
		}
		else {
			$exec = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch");
			
		} */
		
		$exec = $myquery->query("Select * from `rm_system_users` T0
								LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
								LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
								where status = 1");
	while ($row = mysqli_fetch_assoc($exec)) {
		echo " <tr>
					<td><large><i class='ti-folder'></i></large>
						";
					
					/* echo "<a href='rmsystems.php?shared&&gdrive_email=".$row['gdrive_api_email']."'>"; */
					echo "<a href='rmsystems.php?shared&&uid=".$row['users_num']."&&gdrive_email=".$row['gdrive_api_email']."'>";
			
					echo $row['branch_name'] ."&nbsp&nbsp<span class='badge badge-primary'>link</span>";
						
					echo "</a></td>"; 
	}
	
	
		echo "</tr>	";
					
	?>
	

						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-7">
		<div class="card">
			<div class="p-1 card-header">
				<h4 class='p-3 rounded' style='background-color:red; color:white;'><strong>RECENT SHARED FILES... </strong></h4>
			</div>
			<div class="card-block table-border-style p-3">
				<div class="table-responsive">
					<table class="table table-striped" id="recent_sharedfiles_table" style="width:100%;">
						 <thead class="thead-light">
							<tr>
									<th class="small-txt" style="width:5%;">FILE NAME</th>
									<th class="small-txt" style="width:5%;">DOWNL. </br> /  VIEW  </th>
									<th class="small-txt" style="width:5%;">FILE </br> OWNER</th>
									<th class="small-txt" style="width:5%;">DATE & </br> TIME</th>
									
							</tr>
								</thead>
								<tbody>	
								
							 
<?php

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken

/* $get_folders_by_email = $_GET['gdrive_email']; */
$client = new Google_Client();
$client->setApplicationName('Google Drive API PHP Quickstart');
$client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
$client->setScopes(Google_Service_Drive::DRIVE);
$client->setSubject($_SESSION['json_email']);
$client->setAccessType('offline');
	

$service = new Google_Service_Drive($GLOBALS['client']);

$parameters['pageSize'] = 30;
$parameters['q'] = " mimeType!='application/vnd.google-apps.folder'"; 
//"mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false";
$parameters['fields'] = 'files(id, name,modifiedTime,webViewLink,webContentLink,owners), nextPageToken';
$parameters['orderBy'] = 'modifiedTime desc';
//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
	
@$files = $service->files->listFiles($parameters);

foreach( $files as $k => $file ){
		$source = strtotime( $file['modifiedTime']); date_default_timezone_set('asia/Taipei');
		$dateSource = date('m-d-Y h:i A ', $source);
		$download =	"<a href='{$file['webContentLink']}' target='_blank' class='badge badge-success'><h6><i class='ti-download'></i></h6> </a>";
		$view =	"<a href='{$file['webViewLink']}' target='_blank' class='badge badge-primary'><h6><i class='ti-eye'></i></h6> </a>" ;
		echo " <tr>
				<td>
					";
			$forlinkowners = $file['owners'];
			
			foreach ($forlinkowners as $pp => $getowner2){
				
					echo "<a class='small-txt' style='width:10px;white-space: pre-wrap; word-wrap: break-word;''>";
			
						echo folder_rename($file['name'],"to") . "";
						
					echo "</a></td>
					
					
					
					<td>".$download." </br> ".$view."</td>
					<td class='small-txt'><i class='ti-crown '></i>&nbsp&nbsp".retrieve_name($getowner2['emailAddress'])."</td>
					<td class='small-txt' ='width:10%;text-align:center;'>".$dateSource."</td>
					
							"; 
				}
					echo "</tr>	";
}
?>
	

						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	
	
</div>


 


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
$("#recent_sharedfiles_table").dataTable({
	"bPaginate": true,
		scrollY:        "300px",
		scrollX:        true,	
		sorting:        true,	
        scrollCollapse: true,
		"destroy": true,
        paging:         false,
		responsive: true
});
</script>


<script>
[].slice.call(document.querySelectorAll('.toggleDetails')).forEach(function(e){e.onclick = function(){
	this.parentElement.querySelector('.details').classList.toggle('filelistdown')
}})


</script>


</body>
</html>