<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	
  </head>

  <body>
  
<?php if(isset($_POST['searchName'])) { ?>
<?php 
error_reporting(E_ERROR | E_PARSE);
session_start();
require __DIR__ . '/gdrive/vendor/autoload.php';

require __DIR__ . '/functions.php';

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken

  $client = new Google_Client();
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setSubject($_SESSION['json_email']);
  $client->setAccessType('offline');
		
?>

	
<?php

$service = new Google_Service_Drive($GLOBALS['client']);
							
			$getName = $_POST['searchName'];
			$parameters2['pageSize'] = 1000;
			$parameters2['orderBy'] = "modifiedTime desc";
			$parameters2['q'] = "fullText contains '$getName' and mimeType!='application/vnd.google-apps.folder' ";
			$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink,owners), nextPageToken'; 
			$sub_files = $service->files->listFiles($parameters2);
				foreach( $sub_files as $kk => $sub_file ) {
					$source = strtotime( $sub_file['modifiedTime']); date_default_timezone_set('asia/Taipei');
						echo "<tr>
								<td> <i class='ti-files'></i> {$sub_file['name']} </td>
								<td style='text-align:center;'>".format_bytes($sub_file['size'])."</td>
							 ";

						echo "	<td style='text-align:center;'> ". date('m-d-Y h:i A ', $source) ." </td>";
									$owners = $sub_file['owners'];
									foreach ($owners as $pp => $getowner){
										$inDBowner = $getowner['emailAddress'];
											if(retrieve_name($inDBowner) == "Me")  {
											 echo "<td style='text-align:center;'><span class='text-capitalize'> No </span></td>";
											}
											else {
												echo "<td style='text-align:center;'><span class='text-capitalize'> Yes </span></td>";
											}
									echo "<td style='text-align:center;'><i class='ti-crown'></i>&nbsp&nbsp<span class='text-capitalize'>" . retrieve_name($inDBowner) ."</span></td>
										";
									}

						
						echo "
								<td style='text-align:center;'> <a href='{$sub_file['webContentLink']}' target='_blank' class='badge badge-success'><h5><i class='ti-download'></i></h5> </a> </td>
								<td style='text-align:center;'> <a href='{$sub_file['webViewLink']}' target='_blank' class='badge badge-primary'><h5><i class='ti-eye'></i></h5></a></td>                             				 
								
							</tr>
						";							
				}	
?>

<?php }?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>

<script>
$('#example').DataTable({
    "columnDefs": [
        { "type": "file-size", "targets": 1 }
    ],
	 "order": [
	[ 2, 'desc' ]
	] 
});
</script>



</body>
</html>