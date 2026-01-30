<?php 
@session_start();
?>
<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	
  </head>

  <body>
  
<?php if(isset($_POST['searchName'])) { 

error_reporting(E_ERROR | E_PARSE);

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
					/* $source =  $sub_file['modifiedTime']; */
					$timestamp=date('Y-m-d h:i A',strtotime($source));
						echo "<tr>
									<td> <input class='form-check-input mx-5 selected_po' type='checkbox' name='po_num[]' value='{$sub_file['webContentLink']}' id='selected_po'></td>
								<td> <i class='ti-files'></i> {$sub_file['name']} </td>
								<td style='text-align:center;'>".format_bytes($sub_file['size'])."</td>
							 ";

						echo "	<td style='text-align:center;'> ".  date('m-d-Y h:i A ', $source) ." </td>";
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
<!--<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>-->
<script type="text/javascript" src="https://cdn.datatables.net/fixedcolumns/3.3.3/js/dataTables.fixedColumns.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js       "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js  "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js    "></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js      "></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.print.min.js      "></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.11.5/api/sum().js      "></script>

<script>
$('#example').dataTable({
		"paging":   false,
    "columnDefs": [
        { "type": "file-size", "targets": 1 }
    ],
	 "order": [
	[ 2, 'desc' ]
	],
		dom: 'Bfrtip',
		buttons: [
			{
				extend: "pdf", className: "p-2 bg-danger text-white rounded-pill"
			},	
			{
				extend: "excel", className: "p-2 bg-success text-white rounded-pill"
			}
		]
});
</script>

<script>
$('#selectall_po').click(function () {
	$('.selected_po').prop('checked', this.checked);
	});

	$('.selected_po').change(function () {
	  var check = ($('.selected_po').filter(":checked").length == $('.selected_po').length);
	  $('#selectall_po').prop("checked", check);
});


	
$(document).ready(function() {
	 $(document).on('click', '.download_btn', function(e){
		 e.preventDefault(); 
		 var link_id = [];
			$("input[name='po_num[]']:checked").each(function(){
			  
				link_id.push(this.value);
			  	
			});
			var count1 = link_id.length;
		
		function sleep(milliseconds) {
		  var start = new Date().getTime();
		  for (var i = 0; i < 1e7; i++) {
			if ((new Date().getTime() - start) > milliseconds){
			  break;
			}
		  }
		}


		for(var i=0; i<count1; i++){
			
					var url = link_id[i];
					
					sleep(3000); 
					
					document.location = url;
					
					/*   setTimeout(function() {
						  console.log(i);
					  }, 2000); */
					  
					sleep(5000);
			
		}
		
		
	 });
	 

});



</script>

</body>
</html>