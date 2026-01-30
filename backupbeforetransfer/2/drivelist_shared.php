
 
<?php

$api_email = $_SESSION['json_email'];
//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
$db_search = $myquery->query("SELECT * FROM `rm_system_users` T1 
					LEFT JOIN `rm_system_driveinfo` T2 ON T1.drive_id=T2.drive_id 
					LEFT JOIN `rm_system_branch` T3 ON T2.branch = T3.branch_id
					WHERE `gdrive_api_email` = '$api_email'  ")->fetch_assoc();
					$found_DB = $db_search['branches'];
		if ($_SESSION['cfsv2_id'] !== '52' ) {
			$exec = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch WHERE `branches` != '$found_DB'");
		}
		else {
			$exec = $myquery->query("Select * from `rm_system_branch` T1 LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch");
		}
	while ($row = mysqli_fetch_assoc($exec)) {
		echo " <tr>
					<td><large><i class='ti-folder'></i></large>
						";
					
					echo "<a href='rmsystems.php?shared&&gdrive_email=".$row['gdrive_api_email']."'>";
			
					echo $row['branch_name']."&nbsp&nbsp<span class='badge badge-primary'>link</span>";
						
					echo "</a></td>"; 
	}
	
	
		echo "</tr>	";
					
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