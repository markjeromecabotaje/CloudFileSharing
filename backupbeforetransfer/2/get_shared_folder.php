
<head>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">

	
  </head>


 
		
<?php

error_reporting(E_ERROR | E_PARSE);
session_start();
require __DIR__ . '/gdrive/vendor/autoload.php';

require __DIR__ . '/functions.php';

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
include 'conndb.php';
  $client = new Google_Client();
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setAuthConfig('gdrive/json/'. $_SESSION['json'] . '.json');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setSubject($_SESSION['json_email']);
  $client->setAccessType('offline');
		

    $service = new Google_Service_Drive($GLOBALS['client']);
	$getID = $_GET['id'];
	$parameters['pageSize'] = 1000;
    $parameters['q'] = "'$getID' in parents";
	//"mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false";
    $parameters['fields'] = 'files(id, name,modifiedTime,owners), nextPageToken';
	//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
		
    @$files = $service->files->listFiles($parameters);

	
    foreach( $files as $k => $file ){ ?>		
				<tr>
					<td>	
					<?php 	$forlinkowners = $file['owners']; $folder_branch = $_GET['foldername'];
							foreach ($forlinkowners as $pp => $getowner2){
								if(strtotime($file['name']) == false) {
								echo "<a href='rmsystems.php?shared&&id=".$file['id']."&&foldername=".$folder_branch."&&email=".$getowner2['emailAddress']."&&customfname=".$file['name']."'>";
									echo "<i class='ti-folder'></i> " . $file['name'] . "&nbsp&nbsp<span class='badge badge-danger'>Custom</span>";  
								echo "</a>" ;
								}
								else {
									echo "<i class='ti-calendar'></i> " . $file['name'];  
								}
							}
					?>
					</td>	
					<td>
					<?php if (strtotime($file['name']) == false) {echo 'Click the folder name link';} else{  ?>
						<?php echo "<button type='button' class='checklist btn btn-success' data-toggle='modal' data-id=".$file['id']." data-filename=".$file['name']." data-target='#file_list'> "; ?>Check Files Inside</button>
					<?php }?>
								
			<?php }?>   </td>
					</tr>
				</tbody>
			</table>
			
			<div id="file_list" class="modal fade" role="dialog">
					<div class="modal-dialog  modal-xl">
						<!-- Modal content-->
						<div class="modal-content">
						<div class="modal-header">								
								<button type='button' id="button_fname" class='btn btn-success'></button>				
						</div>
						<div class="modal-body">
							
							<h3 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>*You may only View & Download The Files</strong></h3></br></br>
							<div class="table-responsive">			
								<table class='table filelist' id='filelist' style='width:100%'>
									<thead>
										<tr>
											<th style='text-align:center; color:red;'>File Name</th>
											<th style='text-align:center;'>Time Uploaded</th>
											<th style='text-align:center;'>Size</th>
											<th style='text-align:center;'>Download</th>
											<th style='text-align:center;'>View</th>
											
										</tr>											
									</thead>			
								</table>
							</div>
													
													
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
						</div>
					
					</div>
				</div>
<!-- FILES END -->
		
			





<script>

	
$(document).ready(function(){
	$("#example").on('click', '.checklist', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
		e.preventDefault();
		var id2 = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var filename = e.target.getAttribute('data-filename');
		
		$('#button_fname').html(filename);
		
		$('.filelist').DataTable({
			destroy : true,
            "ajax": {
                "url": "get_files_json.php", /* get the json and not needing to insert <td> */
                "type" : "POST",
				"data": { 'folder_id': id2 },
				"dataSrc": ""	 
            },
            "columns": [
                { "data": "filename" },
                { "data": "date_upload" },
                { "data": "size" },
                { "data": "download" },
                { "data": "view" }
            ],
			"order": [
			[ 1, 'desc' ]
			],
			 "columnDefs": [
				{"className": "dt-center", "targets": 1},
				{"className": "dt-center", "targets": 2},
				{"className": "dt-center", "targets": 3},
				{"className": "dt-center", "targets": 4},
				{ "type": "file-size", "targets": 2 },
				{ "type": "datetime-moment", "targets": 1 }
			],			
        });
		
		
	})
});
	



</script>


<script>
$("#example").DataTable({
    "order": [
		[ 0, 'desc' ]
	],
	"columnDefs": [
		 { "searchable": false, "targets": 1 }
	]
} );
</script>



<!-- Javascript for Upload in Custom Folders -->
 <script>
$('input.file_3').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementsByClassName('file_3');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementsByClassName('fileList_3');
	
  for (var i = 0; i < imageArr.files.length; i++){
     var imageSize = imageArr.files[i].size;
     var imageName = imageArr.files[i].name;
     if (imageSize > 10485760){
         var imageSizeArr = 1;
     }
     if (imageSizeArr == 1){
         alert(imageName+': file too big\n');
         imageToBig = true;
     }
     else if (imageSizeArr == 0){
         console.log(imageName+': file ok\n');
     }
  }
  if(imageToBig){
    //give an alert that at least one image is to big
	alert('Max File Size is 10mb');
	document.getElementsByClassName('file').value = "";
	output.innerHTML = "<span class='text-danger'>Please choose again.</span>"
    }
  if (parseInt(imageArr.files.length)>6){
         alert("You can only upload a maximum of 6 files");
			document.getElementsByClassName('file').value = "";
			output.innerHTML = "<span class='text-danger'>*You can only select up to 6 Files</span>"
        }
});  
</script>

 <script>
function validate_3() {
	var branchid = $(".existFolder_3");
	var file = $("file_3");
	if(branchid.val() == '')
    {
        alert('Please select a branch');
        return false;
    }
	if(file.val() == '')
    {
        alert('Please choose files to upload.');
        return false;
    }
	return true;
}
</script>

<script>
function updateList_3() {
    var input = document.getElementsByClassName('file_3');
    var output = document.getElementsByClassName('fileList_3');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>

<!-- END Javascript for Upload in Custom Folders -->
