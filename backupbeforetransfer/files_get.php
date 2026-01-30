
<table class='table filelist' style='width:100%'>
	<thead>
		<tr>
					<th style='text-align:center; color:red;'>File Name</th>
					<th style='text-align:center;'>Time Uploaded</th>
					<th style='text-align:center;'>Size</th>
					<th style='text-align:center;'>Download</th>
					<th style='text-align:center;'>View</th>
			</tr>
				</thead>
				<tbody>		
<?php

$service = new Google_Service_Drive($GLOBALS['client']);
							
			$idfolder = $file['id'];
			$parameters2['pageSize'] = 1000;
			$parameters2['orderBy'] = "modifiedTime desc";
			$parameters2['q'] = "mimeType!='application/vnd.google-apps.folder' and '$idfolder' in parents";
			$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink), nextPageToken'; 
			$sub_files = $service->files->listFiles($parameters2);
				foreach( $sub_files as $kk => $sub_file ) {
					$source = strtotime( $sub_file['modifiedTime']); date_default_timezone_set('asia/Taipei');
						echo "<tr>
								<td style='width:60%;'> <i class='ti-files'></i> {$sub_file['name']} </td>
								<td style='width:10%;text-align:center;'> ". date('m-d-Y h:i A ', $source) ." </td>
								<td style='width:10%;text-align:center;'>". format_Bytes($sub_file['size']) ."</td>
								<td style='width:10%;text-align:center;'> <a href='{$sub_file['webContentLink']}' target='_blank' class='badge badge-success'><h5><i class='ti-download'></i></h5> </a> </td>
								<td style='width:10%;text-align:center;'> <a href='{$sub_file['webViewLink']}' target='_blank' class='badge badge-primary'><h5><i class='ti-eye'></i></h5></a></td>                             				 
								
						</tr>";							
				}	
?>
	</tbody>
</table>
