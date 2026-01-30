<?php 
    include 'gdrive_conn/drivelist_owned_conn.php';

    echo json_encode(getGoogleDriveRootFolder());
    // ;

    $rootfolder = getGoogleDriveRootFolder();

    foreach( $rootfolder as $pp => $cfsroot ) {
									
								$parameters = [
									'pageSize' => 1000,
									'q' => "'{$cfsroot['id']}' in parents",
									'fields' => 'files(id, name,modifiedTime,owners,permissions), nextPageToken'
								];
									
								$files = $service->files->listFiles($parameters);
								
								foreach( $files as $k => $file ){
									echo "
										<tr>
											<td><i class='ti-folder'></i>";
												
												$forlinkowners = $file['owners'];
												foreach ($forlinkowners as $pp => $getowner2){
													echo "<a href='rmsystems.php?mydrive&&id=".$file['id']."&&foldername=".$file['name']."&&email=".$getowner2['emailAddress']."'>&nbsp&nbsp";
												}
														
												if (stripos($file['name'], "from" ) !== FALSE && stripos($file['name'], "to" ) !== FALSE) 
												{
													echo  "Sharing with " . folder_rename($file['name'],"to");
												}
												else {
													echo "Sharing with " . folder_rename($file['name'],"to");
												}
															
												echo "</a></td>";

										echo "<td>";

											$disabled_btn = NULL;

											if($_SESSION['new_storage'] == '1'){
												$disabled_btn = 'disabled';
											}

											echo "<button type='button' class='btn btn-success permit_button' data-toggle='modal' data-id='".$file['id']."' data-filename='".folder_rename($file['name'],"to")."' data-target='#getPermit_Modal' ".$disabled_btn."> ";										
															echo "Check Permission </button>";
											echo '</td>
										</tr>';
								}
							}			

    return ;
?>