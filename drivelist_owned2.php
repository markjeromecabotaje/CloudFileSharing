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
  
<!--<div class="page-header card">
<!--     <div class="row align-items-end">
<!--         <div class="col-lg-8">
<!--             <div class="page-header-title">
<!--                 <i class="icofont icofont-layout bg-c-blue"></i>
<!--                 <div class="d-inline">
<!--                     <h4>My Google Drive</h4>
<!--					 
<!--                 </div>
<!--				  <div class="d-inline">
<!--					&nbsp&nbsp&nbsp&nbsp<h4>Shared Files</h4>
<!--				  </div>
<!--             </div>
<!--         </div>
<!--     </div>
<!-- </div>
<!--	<div class="card">
<!--        <div class="card-header">
<!--			<i class="ti-list"></i>
<!--				<h4>This is your Google Drive</h4>
<!--        </div>
<!--        <div class="card-block table-border-style">
<!--            <div class="table-responsive">
<!--                <table class="table" id="example">
<!--                    <thead>
<!--                        <tr>
<!--								<th>Name</th>
<!--								<th>File ID</th>
<!--								<th>Type</th>
<!--								<th>This is a test column</th>
<!--						</tr>
<!--							</thead>
<!--							<tbody>	
<!--							-->
<?php
error_reporting(E_ERROR | E_PARSE);
session_start();

include 'conndb.php';
require __DIR__ . '/gdrive/vendor/autoload.php';

require __DIR__ . '/functions.php';

//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken


		foreach( $rootfolder as $pp => $cfsroot ) {
					$parameters['pageSize'] = 1000;
					$parameters['q'] = "'{$cfsroot['id']}' in parents"; 
					//"mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false";
					$parameters['fields'] = 'files(id, name,modifiedTime,owners,permissions), nextPageToken';
					//'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
						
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
										echo folder_rename($file['name'],"to");
									}
												
									echo "</a></td>";
									
					
						  
							ECHO " <td>";
								echo "<button type='button' class='btn btn-success permit_button' data-toggle='modal' data-id='".$file['id']."' data-filename='".folder_rename($file['name'],"to")."' data-target='#getPermit_Modal'> ";										
												echo "Check Permission </button>"; ?>
			
					<?php 		
							}
						}
						?>	</td>
						</tr>
					</tbody>
				</table>

				<div id="getPermit_Modal" class="modal fade getpermit" role="dialog">
					<div class="modal-dialog  modal-lg">
						<!-- Modal content-->
						<div class="modal-content">
						<div class="modal-header">
								<h4 class="modal-title"> <?php echo "<button type='button' class='btn btn-success' id='button_fname'>Sharing with"; ?></h4>
								
								<button type="button" class="close" data-dismiss="modal">&times;</button>					
						</div>
						<div class="modal-body">
							<div class="col-xl-13">
								  <div class="sub-title"> • Permission List • </div>
									<!-- Nav tabs -->
									<ul class="nav nav-tabs  tabs" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#permitlist" role="tab">Users</a>
											
										</li>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#createpermit" role="tab">Create New Permission</a>
											 
										</li>
									
									
									</ul>
									<!-- Tab panes -->
									<div class="tab-content tabs card-block">
										<div class="tab-pane active" id="permitlist" role="tabpanel">
											<div class="card-header">
												<h3 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>List of allowed users to</strong></h3></br></br>								
												<h4 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>view & download inside this folder</strong></h4>								
											</div>	
											<div class="table-responsive">		
													<table class='table permissionlist' style='width:130%'>
														<thead>
															<tr>
																		<th style='text-align:center; color:red;'>Display Name</th>
																		<th style='text-align:center;'>Permission Type</th>
																		<th style='text-align:center;'>Email Address</th>
																</tr>
															</thead>
														</table>
																
																
												</div>
										</div>
									
										<div class="tab-pane" id="createpermit" role="tabpanel">
											<div class="card-header">
												<h4 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>*Add new permission here*</strong></h4>							
											</div>
											<form role="form" class="createpermit-form" method="post">
												<input type="text" name="file_id" id='permit_file_id' value="" hidden readonly>
												<div class="row">
													<div class="col-md-8">
														<label for=""  hidden readonly>Permission Type:</label>
														<select class="form-control" name="type" id="type" required="required" hidden readonly >
															<option value="user">User</option>
														</select>
													</div>
												</div>
							
												<div class="row">
													<div class="col-md-8">
														<label for="" hidden readonly >Role:</label>
														<select class="form-control" name="role" id="role" required="required" hidden readonly >
															<!--<option value="">Choose One</option>-->
															<!--<option value="organizer/owner">Organizer/owner</option>
															<!--<option value="fileOrganizer">FileOrganizer</option>
															<!--<option value="writer">Writer</option> -->
															<option value="commenter">Commenter</option>
															<!--<option value="reader">Reader</option> -->
														</select>
													</div>
												</div>
							
												<div class="row">
													<div class="col-md-8">
														<label for="">Branch User:</label>
															 <select name="emailAddress[]" class="form-control emailAddress" required="required" multiple >
																<option value="">Choose Branch </option>
																<?php $get_branch = $myquery->query("Select * From `rm_system_users` T1 
																												LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id`  
																												LEFT JOIN `rm_system_branch` T3 on T2.branch = T3.branch_id ORDER BY `branch_name` ASC");			
																				while($row_b = $get_branch->fetch_assoc()){ 
																?>
																				<option value="<?php echo $row_b['gdrive_api_email'];?>"><?php echo $row_b['branch_name'];?></option>
																				<?php }?> 
															</select>								
																		<script> /* ---If email already permitted then selected in PHP : Remove <script> tag to enable
																		
																			<?php $get_branch = $myquery->query("Select * From `rm_system_users` T1 
																												LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id`  
																												LEFT JOIN `rm_system_branch` T3 on T2.branch = T3.branch_id");			
																				while($row_b = $get_branch->fetch_assoc()){ 
																					foreach ($permit as $pp => $getPermission2){ 
																						if($row_b['gdrive_api_email'] == $getPermission2['emailAddress'] ) { 
																							$try = $getPermission2['emailAddress'];
																			?>
																								<?php if( $getPermission2['emailAddress'] !== $_SESSION['json_email']) {?>
																										<option value="<?php echo $row_b['gdrive_api_email'];?>" <?php if ($getPermission2['emailAddress'] !== $_SESSION['json_email']) { echo "selected"; }?>> <?php echo retrieve_name($row_b['gdrive_api_email']);?></option>		
																						
																										<?php } else { echo ""; } } }?>
																								<?php if ($try == $row_b['gdrive_api_email']) {	
																										echo ""; } 
																									else {
																								?>	
																										<option value="<?php echo $row_b['gdrive_api_email'];?>"><?php echo $row_b['branch_name'];?></option>						
																									<?php }?>
																				<?php }?> 
																				
																				*/
																		</script>
															
													</div>
												</div>
							
												<div class="row" style="margin-top: 15px;" >
													<div class="col-md-12"  >
														<button type="submit" name="create-permission-submit" class="btn btn-info" >Create Permission</button>
													</div>
												</div>
											</form>
										</div>
										
									</div>	
								</div>
						</div>
				<!-- Modal Footer -->
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
						</div>
					
					</div>
				</div> 
				
						
						 



<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>


<script>

	
$(document).ready(function(){
	$("#owned").on('click', '.permit_button', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
		e.preventDefault();
		var id2 = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var filename = e.target.getAttribute('data-filename');
		
		$('#button_fname').html("Sharing with " + filename);
		$('#permit_file_id').val(id2);
		
		$('.permissionlist').DataTable({
			destroy : true,
            "ajax": {
                "url": "permission_list_json.php", /* get the json and not needing to insert <td> */
                "type" : "POST",
				"data": { 'folder_id': id2 },
				"dataSrc": ""	 
            },
            "columns": [
                { "data": "name" },
                { "data": "type" },
                { "data": "email" },
            ],
			"order": [
			[ 0, 'desc' ]
			],
			 "columnDefs": [
				{"className": "dt-center", "targets": 1},
				{"className": "dt-center", "targets": 2},

			],			
        });
		
		
	})
});
	



</script>

<script>
$('#owned').dataTable( {
  "columnDefs": [
		{ "searchable": false, "targets": 1 }
	],
  "order": [
		[ 0, 'asc' ]
	]
} );
</script>

<script>
$(document).ready(Meter = function() {
    var meter = '.js-meter';
    var fill = '.js-meter-fill';
    var input = '.js-meter-input';
    var count = '.js-meter-count';
  var value =  $(input).val();
    
  $(meter).find(count).text(value);
  $(meter).find(fill).attr("style", "bottom:" + value + "%");
  
  $(input).keyup(function() {
    var value =  $(input).val();
    
    $(this).prev(meter).find(count).text(value);
    $(this).prev(meter).find(fill).attr("style", "bottom:" + value + "%");
  });
  
  $(input).click(function() {
    var value =  $(input).val();
    
    $(this).prev(meter).find(count).text(value);
    $(this).prev(meter).find(fill).attr("style", "bottom:" + value + "%");
  });
  
});

</script>
	
<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>  -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script type="text/javascript">

$(document).ready(function(){

  $('.createpermit-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/createpermit.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Creating folder....", text: "Creating Permission....", icon: 'assets/images/loading.gif'});
		loading();

	  },
	 success:function(data){
	 console.log(data);
	 //Success Message == 'Title', 'Message body', Last one leave as it is
	 //  swal("Success!", "Permission Granted!", "success");
	 success("Permission Granted!");
	 },
      error:function(data){
        //Error Message == 'Title', 'Message body', Last one leave as it is
	    // swal("Oops...", "Something went wrong :(", "error");

		error();
      }
    });
    e.preventDefault(); //This is to Avoid Page Refresh and Fire the Event "Click"
  });
});
</script>
</body>
</html>