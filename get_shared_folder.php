
 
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
    /* $parameters['orderBy'] = 'folder,modifiedDate desc,title'; */
	$parameters['orderBy'] = '';
	//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
		
    @$files = $service->files->listFiles($parameters);

	?>
	
	<div class="row">
		<div class="col-lg-6">
				<div class="card">
					<!--<div class="card-header">
						<a href="rmsystems.php">
						<h4><i class="ti-arrow-left"></i><strong>Branch Folders</strong></h4>
						</a>
						<span>*Click the date link to view files inside</span>
					</div>-->
					<div class="card-block table-border-style p-3">
						<div class="table-responsive">
							<table class="table" id="example" width="100%">
								<thead>
									<tr>
											<th>Folder Name</th>
											<th>Check Files</th>

									</tr>
									
										</thead>
										
										<tbody>	
											<?php if($_SESSION['new_storage'] == '1' && $_SESSION['user_type'] == 'HO'){ ?>

												<form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
													<span class="pcoded-micon"><b></b></span>
														&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
														
														<button type="submit" class="myBtn left-navi-modal2 btn btn-round btn-grd-warning" name="g_createfolders" data-toggle='modal' data-target="#gdriveCF_pb"> 
															<i class='icofont icofont-folder'></i>
																Create New Folder
														</button>	
												</form>	

												<form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
														&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
														<button type="submit" class="myBtn left-navi-modal2 btn btn-round hor-grd btn-grd-info " name="g_upload" data-toggle='modal' data-target="#gdriveModal_pb"> 
															<i class='icofont icofont-upload'></i>
																<?php if(isset($_GET['customfname'])) {?> Custom Upload/Update <?php } else {?>Update List<?php }?>
														</button>	
												</form></br></br>
											
											<?php } ?>

											<?php
											
											
											$nonCalenderFolder = "";
											foreach( $files as $k => $file ){ ?>		
									
											<tr>
													<td>
													<?php 	$forlinkowners = $file['owners']; $folder_branch = $_GET['foldername'];
													
															foreach ($forlinkowners as $pp => $getowner2){
																
																if(strtotime($file['name']) == false) {
																	//  echo "<a href='rmsystems.php?shared&&id=".$file['id']."&&foldername=".$folder_branch."&&email=".$getowner2['emailAddress']."&&customfname=".$file['name']."'>";
																	// 	echo "<i class='ti-folder'></i> " . $file['name'] . "&nbsp&nbsp<span class='badge badge-danger'>Custom</span>";  
																			
																	// echo "</a>" ; 
																	
																		// echo "-";
																}
																else {
																		echo "<i class='ti-calendar'></i> " . $file['name'] ;  
																}
															}
													?>
													</td>	
													
													<td>
													<?php if (strtotime($file['name']) == false) {echo 'Click the folder name link';} else{  ?>
														<?php echo "<button type='button' class='checklist btn btn-success' style='font-size:12px;' data-toggle='modal' data-id=".$file['id']." data-filename=".$file['name']." data-target='#file_list'> "; ?>Check Files Inside</button>
													<?php }?>
																
											<?php }?>   
													</td>
													
											</tr>
										</tbody>
								</table>
												
						</div>
					</div>
				</div>
		</div>
		
		<div class="col-lg-6 ">
			<div class="card">

				<div class="card-block table-border-style p-3">
					<div class="table-responsive">
						<table class="table" id="example2">
							<thead>
								<tr>
										<th>Sub-Folders :</th>

								</tr>
								
									</thead>
									
									<tbody>	
										<?php 
										@$uid = $_GET['uid'];
										foreach( $files as $k => $file ){ ?>		
								
										<tr>
											
												<?php 	$forlinkowners = $file['owners']; $folder_branch = $_GET['foldername'];
												
														foreach ($forlinkowners as $pp => $getowner2){
															
															if(strtotime($file['name']) == false) {
																echo "	<td style='white-space: pre-wrap; word-wrap: break-word;'><a href='rmsystems.php?shared&&uid=".$uid."&&id=".$file['id']."&&foldername=".$folder_branch."&&email=".$getowner2['emailAddress']."&&customfname=".$file['name']."&&full_name=".$_GET['full_name']."'>";
																	echo "<i class='ti-folder'></i> " . $file['name'] . "&nbsp&nbsp<span class='badge badge-danger'>Custom</span>";  
																echo "</a>		</td>" ;
															}
															
														}
												?>

											</tr>					
										<?php }?>   
												
												
									
									</tbody>
							</table>
											
					</div>
				</div>
			</div>
		</div>
		
	</div>
	
	
			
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
		
			
<!-- Modal -->
<!-- Create Folder Modal -->	
			<div class="modal fade" id="gdriveCF_pb" role="dialog" aria-labelledby="gdriveCFLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
					<div class="modal-header">
						<h2 class='p-1 rounded d-block' style='background-color:SandyBrown; color:white;'><strong>Creating Custom Folder...</strong></h2>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
						<div class="modal-body">
							<div class="container">
								<div class="row justify-content-center">
									<div class="col-md-8">
										<div class="card">
											<div class="card-body">
												<form role="form" id="createfolder-form-pb" method="post">
													<div class="form-group">
														<label for="name" class="cols-sm-2 control-label">Preferred Folder Name:</label>
														<div class="cols-sm-10">
															<div class="input-group">
																<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="foldername" tabindex="1" onkeypress="return /^[a-zA-Z_@/()'-= ]+$/i.test(event.key)" placeholder="Type Folder Name"> </br>
															</div>
														</div>
													</div>
												<select name="existFolder2"class="form-control" hidden required>
													<?php $idFolder = $_GET['id']; $whereFolder = $_GET['foldername'];?>
													<option value='<?php echo $idFolder;?>'>*Create here - <?php echo folder_rename($whereFolder,"to"); ?></option>
												</select>
												<button type="submit" name="createFolderButton" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																		Create Folder</button>
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>		
						</div>
					</div>
				</div>
			</div>
<!-- End Create Folder Modal -->
	
<!-- Upload Custom Folders START-->
		<div class="modal fade" id="gdriveModal_pb" tabindex="" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h2 id="exampleModalLabel">Custom Upload/Update </br> </h5><br/>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
					<div class="col-sm-12">
						<div class="sub-title"> • Files • </div>
						<!-- Nav tabs -->
						<ul class="nav nav-tabs  tabs" role="tablist">
						<?php if(isset($_GET['customfname'])) {?>
							<li class="nav-item">
								<a class="nav-link active" data-toggle="tab" href="#home1" role="tab">Custom Upload</a>
							</li>
						<?php }?>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#home2" role="tab">Update List</a>
							</li>
						
						</ul>
<!-- Upload in a Custom Folder-->
							<div class="tab-content tabs">
								<?php if(isset($_GET['customfname'])) {?>
								<div class="tab-pane active" id="home1" role="tabpanel">
									<div class="col-sm-12">
									<?php if(!isset($_GET['customfname'])) {?>
										<h5 class='p-3 rounded' style='background-color:GoldenRod; color:white;'><strong>*Upload Files in Custom Folders:</strong></h5>
									<?php  } else { $service = new Google_Service_Drive($GLOBALS['client']);

									$folder_id2 = $_GET['id'];  	
					
									@$results = $service->files->get($folder_id2);
									$brName = $results->getname();?>
										<h5 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>*Upload Files in <?php echo $brName;?></strong></h5>
									<?php  } ?>
									</div>		
									<!--<form action="gdrive/classes/upload.php" id="gdrive-upload-" method="post" enctype="multipart/form-data" onSubmit="return validate_2();" class="md-float-material upload_form">-->
									<form id="gdrive-upload-inFolder-form" method="post" enctype="multipart/form-data" onSubmit="return validate_2();" class="md-float-material upload_form">
										<?php if(!isset($_GET['customfname'])) {?>
											<div class="input-group">
												<span class="md-line">Please Select A Folder: &nbsp</span> 
													<select name="existFolder" class="form-control">
														<option value=''>Please choose a folder </option>
														<?php 	$idFolder = $_GET['id']; $whereFolder = $_GET['foldername'];
																$listsubfolders['pageSize'] = 1000;
																$listsubfolders['q'] = "mimeType='application/vnd.google-apps.folder' and '$idFolder' in parents";	
																@$sub_folders = $service->files->listFiles($listsubfolders);
														?>
														<?php 	foreach( $sub_folders as $k => $file ){ ?>
																	<?php if(!isset($_GET['customfname']) && strtotime($file['name']) == false) {?>
																	<option value="<?php echo $file['id'];?>" ><?php echo $file['name']; ?></option>	
																	<?php } else {}?>
														<?php }   ?>
														
														</option>
													</select>
											</div>
										<?php }else {?>
											<div class="input-group">
													<select name="existFolder" class="form-control" readonly>
														<option value='<?php echo $_GET['id'];?>'><?php echo $_GET['customfname'];?> </option>
													</select>
											</div>
										<?php }?>
											<div class="input-group">
												<span class="md-line">Choose Files (max.70mb): &nbsp </span>
												<input type="file" name="file[]" id="file_2" class="file form-control" onchange="javascript:updateList_2()" multiple>
											</div>
											
											<div class="input-group">
												<div id="fileList_2"></div>
											</div> 	
											
												<input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>
												<input type="text" name="custom_fname" value="<?php if (isset($_GET['customfname'])) {echo $_GET['customfname']; } else { echo " ";}?>" hidden readonly>	
												<input type="text" name="root_fname" value="<?php if (isset($_GET['foldername'])){echo $_GET['foldername']; } else { echo " ";}?>" hidden readonly>											
											<div class="input-group">	
											<?php 	$log_userid = $_SESSION['cfsv2_id']; 
													$db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
												<input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
											</div>
											
											<div class="row m-t-30">                                                                          
											<div class="col-md-12">																		    
													<button type="submit" name="submit" onClick="loading()" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																	Upload</button>
												</div>
									</form>				
									</div>
								</div>	
							<?php }?>
<!-- Update Per Date File List-->
									<div class="tab-pane<?php if(!isset($_GET['customfname'])) {echo "active";}?>" id="home2" role="tabpanel">
											<div class="card-header">
												<h5 class='p-3 rounded' style='background-color:GoldenRod; color:white;'><strong>*Please Choose a file to update  list</strong></h5>						
											</div>	
										<div class="container">
											<div class="row justify-content-center">
												<div class="col-md-8">
													<div class="card">
														<div class="card-body">
														<!--<form id="gdrive-update-folder-form" method="post" enctype="multipart/form-data" class="md-float-material upload_form">-->
															<form action="gdrive/classes/update_list_date.php" method="post" enctype="multipart/form-data" onSubmit="return validate_3();" class="md-float-material upload_form">
													
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Select a Date Folder: </label>
																<div class="cols-sm-10">
																	<div class="form-group">
																		<select name="existFolder" id="datelist" class="form-control" required="required">
																			<?php foreach( $files as $k => $file ){?>
																				<?php if(strtotime($file['name']) !== false) {?>
																			<option value='<?php echo $file['id'];?>'><?php echo $file['name'];?> </option>
																				<?php } else {}?>
																			<?php }?>
																		</select>
																	</div>
																</div>
															</div>
																<div class="form-group">
																	<span class="md-line">Choose Files (max.70mb): &nbsp </span>
																	<input type="file" name="file[]" id="file_3" class="file form-control" onchange="javascript:updateList_3()" multiple>
																</div>
																<div class="form-group">
																	<div id="fileList_3"></div>
																</div> 
																</div>
															<div class="form-group">
																<div class="fileList_3"></div>
															</div> 	
															
																<input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>	
																<input type="text" name="custom_fname" value="<?php if (isset($_GET['customfname'])) {echo $_GET['customfname']; } else { echo " ";}?>" hidden readonly>	
																<input type="text" name="root_fname" value="<?php if (isset($_GET['foldername'])){echo $_GET['foldername']; } else { echo " ";}?>" hidden readonly>	
																<input type="text" name="current_folder_id" value="<?php if (isset($_GET['id'])){echo $_GET['id']; } else { echo " ";}?>" hidden readonly>	
																
																
															<div class="form-group">	
																<?php 	$log_userid = $_SESSION['cfsv2_id']; 
																	$db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
																<input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
															</div>	
															
															<div class="form-group ">
																<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																					Update</button>
															</div>
														</form>																
													</div>
												</div>
											</div>
										</div>
									</div>			
							</div>
					</div>
					</div>
				</div>	
				</div>
			</div>		
		</div>



<!-- END Upload Custom Folders -->
<!-- End Modal  -->




<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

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
	"ordering": false,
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
    // //  10 MB
	//  if (imageSize > 10485760){
    //      var imageSizeArr = 1;
    //  }

	// 80 MB
	if (imageSize > 83886080) {
		alert("Image size must not exceed 80 MB");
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
	alert('Max File Size is 70mb');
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


<!-- Javascript for Upload in Custom Folders -->
 <script>
$('#file_2').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_2');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_2');
  var totalSize = 0;

  $("#file_2").each(function() {
    for (var i = 0; i < this.files.length; i++) {
      totalSize += this.files[i].size;
    }
  });

  var valid = totalSize <= 83886080;
  if (!valid) {
    
	imageToBig = true;
	/* alert('Over Max Size'); */
  }
  
  
  
  if(imageToBig){
    //give an alert that at least one image is to big
	alert('Max File Size is 70mb');
	document.getElementById('file_2').value = "";
	output.innerHTML = "<span class='text-danger'>Please choose again.</span>"
    }
});  
</script>

<script>
function validate_2() {
	var branchid = $("#existFolder_2");
	var file = $("#file_2");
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
	return setTimeout(function(){
		location.reload();
	}, 2000);
}
</script>

<script>
function updateList_2() {
    var input = document.getElementById('file_2');
    var output = document.getElementById('fileList_2');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>
<!-- END Javascript for Upload in Custom Folders -->
 
<script>
	 onSubmitUploadForm("#gdrive-upload-inFolder-form","d");
</script>