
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
									<th style="width:5%;">Branch/Department Lists</th>
							</tr>
								</thead>
								<tbody>	
																
								<?php

								$api_email = $_SESSION['json_email'];
								//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
									$user_type = $_SESSION['user_type'] ?? '';

									$exec = NULL;

									// Branch List
									if($user_type == 'BRANCH'){
										$exec = $myquery->query("Select *, T0.users_num AS user_id from `rm_system_users` T0
											LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
											LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
											where status = 1 AND user_id IN (151,163,164,165,166,167)");
									} // HO LIST
									elseif($user_type == 'HO'){
										$exec = $myquery->query("Select * from `rm_system_users` T0
												LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
												LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
												where status = 1
												GROUP BY T1.branch_name");
									} // N/A User Type
									else{
										$exec = $myquery->query("Select * from `rm_system_users` T0
												LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
												LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
												where status = 99999
												GROUP BY T0.full_name");			
									}

								while ($row = mysqli_fetch_assoc($exec)) {
								
									$avail_btn = NULL;

									if($_SESSION['new_storage'] != $row['new_storage']){
										$avail_btn = "onclick='return false;'";
									}

									echo " <tr>
												<td><large><i class='ti-folder'></i></large>
													";
												
												/* echo "<a href='rmsystems.php?shared&&gdrive_email=".$row['gdrive_api_email']."'>"; */
												echo "<a href='rmsystems.php?shared&&uid=".$row['users_num']."&&gdrive_email=".$row['gdrive_api_email']."&&full_name=".$row['full_name']."&&drive_id=".$row['drive_id']."&&new_storage=".$row['new_storage']."' ".$avail_btn.">";
										
												echo $row['branch_name'] ."&nbsp&nbsp<span class='badge badge-primary'>link</span>";

												if($_SESSION['new_storage'] == $row['new_storage']){
													echo "&nbsp&nbsp<span class='badge badge-success'>Accessible</span>";
												}else{
													echo "&nbsp&nbsp<span class='badge badge-danger'>Not Accessible Login The New Storage Account</span>";
												}

												if($row['new_storage'] == '1'){
													echo "&nbsp&nbsp<span class='badge badge-success'>New Storage</span>";
												}else{
													echo "&nbsp&nbsp<span class='badge badge-danger'>Old Storage</span>";
												}
													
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

							function getAllFilesInFolder($service, $folderId, &$allFiles = [])
							{
								$pageToken = null;
								do {
									// 1️⃣ Fetch items inside the folder
									$params = [
										'pageSize' => 30,
										'q' => "'{$folderId}' in parents and trashed=false",
										'fields' => 'nextPageToken, files(id, name, mimeType, modifiedTime,webViewLink,webContentLink,owners)',
										'pageToken' => $pageToken
									];
									$results = $service->files->listFiles($params);

									foreach ($results->files as $k => $file ) {

										if(count($allFiles) < 11){
											if ($file['mimeType'] === 'application/vnd.google-apps.folder') {
											// 🔁 If item is a folder, search inside it
											getAllFilesInFolder($service, $file['id'], $allFiles);
											} else {
												// ✅ It's a file → add to final list
												$allFiles[] = [
													'name' => $file['name'],
													'id' => $file['id'],
													'mimeType' => $file['mimeType'],
													'modifiedTime' => $file['modifiedTime'],
													'webViewLink' => $file['webViewLink'],
													'webContentLink' => $file['webContentLink'],
													'owners' => $file['owners'],
												];
											}
										}else{
											break;
										}

									
									}

									$pageToken = $results->getNextPageToken();
								} while ($pageToken);

								return $allFiles;
							}

							//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
							// Adjustment commonwealth testing
							if($_SESSION['new_storage'] == '1'){

								$client = new Google_Client();
								$client->setApplicationName('Google Drive API PHP Quickstart');
								$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
								//('gdrive/json/'.$_SESSION['json'] .'.json');
								$client->setScopes(Google_Service_Drive::DRIVE);
								$client->setSubject('ef-cfsv2@efcfsv2.net');
								//($_SESSION['json_email']);
								$client->setAccessType('offline');
															
								$service = new Google_Service_Drive($GLOBALS['client']);
								//change  CFS folder here if exist
								$parameters['pageSize'] = 30;
								$parameters['q'] = "name='{$_SESSION['full_name']}' and trashed=false and mimeType='application/vnd.google-apps.folder'";
								$parameters['fields'] = 'files(id, name,modifiedTime,webViewLink,webContentLink,owners), nextPageToken'; 
								$parameters['orderBy'] = 'modifiedTime desc';

								@$files = $service->files->listFiles($parameters);



								if (count($files->files) > 0) {
								$rootId = $files->files[0]->id;

								

								// Step 2: Fetch all files (including nested subfolders)
								$allFiles = getAllFilesInFolder($service, $rootId);
								
									// Display results
									foreach( $allFiles as $k => $file ){
										

											// echo json_encode($f);
											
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

								} else {
									echo "❌ Root folder not found.";
								}
								


								
							// End of commonwealth testing
							}else{

								$client = new Google_Client();
								$client->setApplicationName('Google Drive API PHP Quickstart');
								$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
								//('gdrive/json/'.$_SESSION['json'] .'.json');
								$client->setScopes(Google_Service_Drive::DRIVE);
								$client->setSubject($_SESSION['json_email']);
								//($_SESSION['json_email']);
								$client->setAccessType('offline');
															
								$service = new Google_Service_Drive($GLOBALS['client']);
										//change  CFS folder here if exist
									$root['pageSize'] = 1;
									$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
									$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
									@$rootfolder = $service->files->listFiles($root);

								$service = new Google_Service_Drive($GLOBALS['client']);

								$parameters['pageSize'] = 30;
								$parameters['q'] = " mimeType!='application/vnd.google-apps.folder'"; 
								//"mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false";
								$parameters['fields'] = 'files(id, name,modifiedTime,webViewLink,webContentLink,owners), nextPageToken';
								$parameters['orderBy'] = 'modifiedTime desc';

									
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
							}

							//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
							?>
	

						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	
	
</div>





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