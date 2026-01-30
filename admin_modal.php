<?php
			
		include 'conndb.php';
	
		//require __DIR__ . '/gdrive/vendor/autoload.php';
		//
		//$client = new Google_Client();
		//$client->setApplicationName('Google Drive API PHP Quickstart');
		//$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
		////('gdrive/json/'.$_SESSION['json'] .'.json');
		//$client->setScopes(Google_Service_Drive::DRIVE);
		//$client->setSubject($_SESSION['json_email']);
		////($_SESSION['json_email']);
		//$client->setAccessType('offline');
		//							
		//$service = new Google_Service_Drive($GLOBALS['client']);
		//		//change  CFS folder here if exist
		//	$root['pageSize'] = 10;
		//	$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
		//	$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
		//	@$rootfolder = $service->files->listFiles($root);
			
			
?>
		<div class="modal fade" id="admin_button" role="dialog" aria-labelledby="gdriveCFLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h2 class='p-1 rounded d-block' style='background-color:SandyBrown; color:white;'><strong>Manage Other Drives...</strong></h2>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
					<div class="modal-body">
					
		
							<div class="col-lg-12">
								<div class="sub-title">• Admin Settings •</div>
								<!-- Nav tabs -->
								<ul class="nav nav-tabs md-tabs" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" data-toggle="tab" href="#manage" role="tab">Manage Drive</a>
										<div class="slide"></div>
									</li>
									<li class="nav-item">
										<a class="nav-link" data-toggle="tab" href="#user_m" role="tab">User Management</a>
										<div class="slide"></div>
									</li>
										<li class="nav-item">
										<a class="nav-link" data-toggle="tab" href="#add_u" role="tab">Add New User</a>
										<div class="slide"></div>
									</li>
									<li class="nav-item">
										<a href="rmsystems.php?admin_storagelist" target="_blank" class="nav-link" role="tab">Storage List</a>
										<div class="slide"></div>
									</li>
								
								</ul>
								<!-- Tab panes -->
								<div class="tab-content card-block">
									<div class="tab-pane active" id="manage" role="tabpanel">
										<div class="container">
											<div class="row justify-content-center">
												<div class="col-md-8">
													<div class="card">
														<div class="card-body">
															<form role="form" id="set-dif-json" method="post">
																<div class="form-group">
																	<label for="name" class="cols-sm-2 control-label">Select Drive To Manage:</label>
																	<div class="cols-sm-10">
																		<div class="input-group">
																			<select type="text" class="form-control" name="setjson" placeholder="Select Drive"  required />
																				<option value=''>Please Select Drive </option>
																				<?php 
																						$new_storage_validation = NULL;
																						if($_SESSION['new_storage'] == '1'){
																							$new_storage_validation = 'WHERE T2.`new_storage` = 1';
																						}else{
																							$new_storage_validation = 'WHERE T2.`new_storage` IS NULL';
																						}
																						
																						$api_select = $myquery->query('Select * From `rm_system_users` T1 
																									LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
																									'.$new_storage_validation.'
																									ORDER BY `gdrive_api_json` ASC');
																					while($row_json = $api_select->fetch_assoc()){	
																				?>
																					<option value='<?php echo $row_json['users_num'];?>'><?php echo $row_json['gdrive_api_json'];?> </option>
																				<?php }?>
																			</select>
																		</div>
																	</div>
																</div>
															
															<button type="submit" name="createFolderButton" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																					Manage Drive</button>
															</form>
														</div>
													</div>
												</div>
											</div>
										</div>	
									</div>
									
									<div class="tab-pane" id="user_m" role="tabpanel">
										<div class="card-header">
												<!-- <h3 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>List of allowed users to</strong></h3></br></br>	 -->							
							
										</div>	
										<div class="table-responsive">		
											<table class='table userlist' id='userlist' style='width:130%'>
												<thead>
													<tr>
														<th style='text-align:center; color:red;'>Full Name</th>
														<th style='text-align:center;'>UserCode</th>
														<th style='text-align:center;'>Password</th>
														<th style='text-align:center;'>Branches</th>
														<th style='text-align:center;'>Option</th>
													</tr>
												</thead>
											</table>		
										</div>
									</div>
									
									<div class="tab-pane" id="add_u" role="tabpanel">
										<form role="form" id="add-user-json" method="post">			
												<div class="input-group">
													<span class="md-line">Full Name:&nbsp</span>
															<input type="text" class="form-control" name="full_name" placeholder="Full Name" required>											
												</div>
												<!-- <div class="input-group">
												<!-- 	<span class="md-line">Department:&nbsp</span>
												<!-- 		<input type="text" class="form-control" name="dept" placeholder="Department" >                 
												<!-- </div> -->
												<div class="input-group">
													<span class="md-line">Assign User Code:&nbsp</span>
														<input type="text" class="form-control" name="usercode" placeholder="user code" required>                 
												</div>
												<div class="input-group">
													<span class="md-line">DriveID:&nbsp</span>
														<input type="text" class="form-control" name="driveid" placeholder="drive id" required>                 
												</div>
											
												<div class="input-group">
													<span class="md-line">gdrive api json:&nbsp</span>
														<input type="text" class="form-control" name="json" placeholder="json" required>                 
												</div>
												<div class="input-group">
													<span class="md-line">gdrive api email:&nbsp</span>
														<input type="text" class="form-control" name="apiemail" placeholder="api email" required>                 
												</div>
											
												<div class="input-group">
													<span class="md-line">branch name:&nbsp</span>
														<input type="text" class="form-control" name="branchname" placeholder="branch name" required>                 
												</div>
												<div class="input-group">
													<span class="md-line">address:&nbsp</span>
														<input type="text" class="form-control" name="address" placeholder="address" required>                 
												</div>
												
												<div class="row m-t-30">
													<div class="col-md-12">
														<button type="submit" name="submitReq" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																		Add</button>
													</div>
												</div>
											</form>
									</div>
									
									<div class="tab-pane" id="storage_list" role="tabpanel">
										<p class="m-0">Maintenance...</p>
									</div>
									
								</div>
							</div>
											
					</div>
				</div>
			</div>
		</div>
		
		<div id="update_user_modal" class="modal fade">
			<div class="modal-dialog modal-dialog-centered">
				<!-- Modal content-->
				<div class="modal-content">
				<div class="modal-header">
						<h4 class="modal-title"> <?php echo "<button type='button' class='btn btn-success cfsv2_usercode'></button>" ?></h4>								
						<!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->					
				</div>															
				<div class="modal-body">
		<!-- Update Body-->
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-md-8">
							<div class="card">
								<div class="card-body">
									<form role="form" id="update-userinfo-form" method="post">
										
										<input type="text" class="form-control" name="u_id" id="cfsv2_user_id" placeholder="ID" hidden readonly />
										<div class="form-group">
											<label for="name" class="cols-sm-2 control-label">Full Name:</label>
											<div class="cols-sm-10">
												<div class="input-group">
													<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
													<input type="text" class="form-control" name="full_name"  id="update_full_name" placeholder="Surname" />
												</div>
											</div>
										</div>
										
										<div class="form-group">
											<label for="name" class="cols-sm-2 control-label">Usercode:</label>
											<div class="cols-sm-10">
												<div class="input-group">
													<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
													<input type="text" class="form-control" name="user_code"  id="update_usercode" placeholder="First Name" />
												</div>
											</div>
										</div>
										
										<div class="form-group">
											<label for="name" class="cols-sm-2 control-label">Password:</label>
											<div class="cols-sm-10">
												<div class="input-group">
													<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
													<input type="text" class="form-control" name="pword" id="update_pword" placeholder="Password" />
												</div>
											</div>
										</div>
											
										<div class="form-group">
											<label for="name" class="cols-sm-2 control-label">Branches:</label>
											<div class="cols-sm-10">
												<div class="input-group">
													<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
													<select type="text" class="form-control text-center col-lg-6" name="branches" id="update_branches">
														<option value="Y">Yes</option>
														<option value="N">No</option>
													</select>
												</div>
											</div>
										</div>
										
										
										
										<!-- <div class="form-group">
											<label for="name" class="cols-sm-2 control-label">Branch: <span>(leave blank if not going to update)</span></label>
											<div class="cols-sm-10">
												<div class="input-group">
													<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
													<select id="update_branch" class="form-control" name="branch"  placeholder="Branch"  />
														<option value=''>Please Select Branch </option>
													<?php 	//$result2 = $myquery->query("SELECT * FROM `rm_system_branch` ORDER BY `branch_name` ASC");
															//while($row2 = $result2->fetch_assoc()){	
														?>
															<option value='<?php //echo $row2['branch_name'];?>'><?php //echo $row2['branch_name'];?> </option>
														<?php //}?>
													</select>
												</div>
											</div>
										</div> -->
														
										
										<div class="form-group ">
											<div class="cols-sm-10">
												<div class="input-group">
											<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																Update</button>
												</div>
											</div>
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
						 
<!--<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- restrict file type <script>
<!-- $("#upload_form").bind("submit", function() {
<!-- var ext = $('#file').val().split('.').pop().toLowerCase();
<!-- if($.inArray(ext, ['gif','png','jpg','jpeg']) == -1) {
<!--     alert('invalid extension!');
<!-- 	return false;
<!-- }
<!-- });
<!-- </script> -->

<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script type="text/javascript">

$(document).ready(function(){

  $('#set-dif-json').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/set_json.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Creating folder....", text: "Setting Up Drive...", icon: 'assets/images/loading.gif'});

		loading();

		$('#admin_button').modal('hide');
	  },
		success:function(data){
		console.log(data);
		//Success Message == 'Title', 'Message body', Last one leave as it is
		// swal({ message: "Creating folder....", text: "Setting Up Drive...", icon: 'assets/images/loading.gif'});

		success("Creating folder....");

		setTimeout(function(){
			window.location.reload();
		}, 1500);
		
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

<script type="text/javascript">

$(document).ready(function(){

  $('#add-user-json').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/adduser_cfsv2.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Creating folder....", text: "Adding User...", icon: 'assets/images/loading.gif'});

		loading();
	  },
		success:function(data){
		console.log(data);
		//Success Message == 'Title', 'Message body', Last one leave as it is
			if(data == 2) {
					// swal("Success!", "User Succesfully Added!", "success");

					success("User Succesfully Added!");
			}
			else  {
					// swal("Error!",	data, "error");
					error();

			}
	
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



<script type="text/javascript">

$(document).ready(function(){

  $('#update-userinfo-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/upuser_cfsv2.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Updating User....", text: "Updating User...", icon: 'assets/images/loading.gif'});

		loading();
	  },
		success:function(data){
		console.log(data);
		//Success Message == 'Title', 'Message body', Last one leave as it is
		// swal("Success!", "User Updated!", "success");

		success("User Updated!");
		$("#userlist").DataTable().ajax.reload(null,false)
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


<script>
$(document).ready(function(){
	$("#userlist").on('click', '.userget', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
		e.preventDefault();
		var id = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var f_name = e.target.getAttribute('data-fname'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var user_code = e.target.getAttribute('data-username'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var branches = e.target.getAttribute('data-branches'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
				
		$(".cfsv2_usercode").html(user_code);		
		$("#update_full_name").val(f_name);		
		$("#update_usercode").val(user_code);
		
		$("#update_branches").val(branches).trigger('change')
	
		$("#cfsv2_user_id").val(id);		
	
	});
	
});

</script>


<script>
$(document).ready(function () {
$('#userlist').DataTable({
			   destroy: true,
            "ajax": {
                "url": "json_userlist.php", /* get the json and not needing to insert <td> */
                "dataSrc": "",
            },
            "columns": [
                { "data": "name" },
                { "data": "usercode" },
                { "data": "password" },
                { "data": "branches" },
                { "data": "action" }
            ],
			"order": [
			[ 0, 'asc' ]
			
			]			
        });
	});
		
</script>