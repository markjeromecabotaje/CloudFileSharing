<head>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	
  </head>
  
<!-- Swindler Start Modal -->
				<div id="swind" class="modal fade container-fluid" tabindex="-1" role="dialog">
					<div class="modal-dialog  modal-xl">
	<!-- Modal content-->
						<div class="modal-content">
						<div class="modal-header bg-info">
								<h4 class="font-weight-bold modal-title text-center"> Swindlers </h4>								
								<button type="button" class="close" data-dismiss="modal">&times;</button>					
						</div>
						<div class="modal-body">
							<div class="col-lg-12">
								<div class="sub-title">*Reload the page if data not showing*</div>
								<!-- Nav tabs -->
								<ul class="nav nav-tabs  tabs" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" data-toggle="tab" href="#list_swindler" role="tab">Swindler List</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" data-toggle="tab" href="#add_swindler" role="tab">Add Swindler</a>
									</li>
								
								</ul></br>
<!-- Swindler List -->
								<div class="tab-content tabs">
									<div class="tab-pane active" id="list_swindler" role="tabpanel">
										<div class="table-responsive">
											<form role="form" id="delete-swindler-form" method="post">
												<table class='table swindlers_list' id='swind_id_get' style='width:100%'>
													<thead>
														<tr>
															<th style='text-align:center; color:red;'>SSS Number</th>
															<th style='text-align:center;'>Surname</th>
															<th style='text-align:center;'>First Name</th>
															<th style='text-align:center;'>Middle Name</th>
															<th style='text-align:center;'>Suffix</th>
															<th style='text-align:center;'>Pension Type</th>
															<th style='text-align:center;'>Branch</th>
															<th style='text-align:center;'>Other Lending</th>
															<th style='text-align:center;'>Swindler Type</th>
															<th style='text-align:center;'>Option</th>
														</tr>											
													</thead>			
												</table>
											</form>
										</div>
									</div>
<!-- END Swindler List-->


<!-- Add new swindler tab-->				
									<div class="tab-pane" id="add_swindler" role="tabpanel">
									<div class="container">
										<div class="row justify-content-center">
											<div class="col-md-8">
												<div class="card">
													<div class="card-body">
														<form role="form" id="add-swindler-form" method="post">
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">SSS Number:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="sss" id="sss" placeholder="SSS Number"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Surname:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="sname" id="sname" placeholder="Surname"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">First Name:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="fname" id="fname" placeholder="First Name"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Middle Name:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Suffix:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="suffix" id="suffix" placeholder="Suffix"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Pension Type:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="p_type" id="p_type" placeholder="Pension Type"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Branch:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<select type="text" class="form-control" name="branch" placeholder="Branch"  />
																			<option value=''>Please Select Branch </option>
																			<?php $result2 = $myquery->query("SELECT * FROM `rm_system_branch` where `branches` = 'Y' ORDER BY `branch_name` ASC");
																				while($row = $result2->fetch_assoc()){	
																			?>
																				<option value='<?php echo $row['branch_name'];?>'><?php echo $row['branch_name'];?> </option>
																			<?php }?>
																		</select>
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Other Lending:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="o_lending" id="o_lending" placeholder="Other Lending"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
																<label for="name" class="cols-sm-2 control-label">Swindler Type:</label>
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<select type="text" class="form-control" name="swindler_type" placeholder="Swindler Type"  />
																			<option value='Existing'>Existing </option>
																			<option value='Non existing'>Non Existing </option>
																			
																		</select>
																	</div>
																</div>
															</div>
															
															<div class="form-group ">
																<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																					Add</button>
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
					
																

						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
						</div>
					</div>
				</div>
			
			
			
<!-- Swindler Modal END -->

									
<!-- Update swindler modal -->	
														<div id="update_swindler_modal" class="modal fade test">
															<div class="modal-dialog modal-dialog-centered">
																<!-- Modal content-->
																<div class="modal-content">
																<div class="modal-header">
																		<h4 class="modal-title"> <?php echo "<button type='button' class='btn btn-success'>" .$row['sss_num'] ."</button>" ?></h4>								
																		<!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->					
																</div>															
																<div class="modal-body">
<!-- Update Body-->
																<div class="container">
																	<div class="row justify-content-center">
																		<div class="col-md-8">
																			<div class="card">
																				<div class="card-body">
																					<form class="update-swindler-form" role="form" method="post">
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">SSS Number:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<input type="text" class="form-control" name="s_id" id="update_swind_id" placeholder="SSS Number" hidden readonly />
																									
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="sss" id="update_sss" placeholder="SSS Number" value="<?php echo $row['sss_num'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Surname:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="sname"  id="update_swindler_surname" placeholder="Surname" value="<?php echo $row['surname'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">First Name:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="fname"  id="update_swindler_fname" placeholder="First Name" value="<?php echo $row['firstname'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Middle Name:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="mname" id="update_swindler_mname" placeholder="Middle Name" value="<?php echo $row['middle_name'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Suffix:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="suffix" id="update_suffix" placeholder="Suffix" value="<?php echo $row['suffix'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Pension Type:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="p_type" id="update_ptype" placeholder="Pension Type" value="<?php echo $row['pension_type'];?>" />
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Branch: <span>(leave blank if not going to update)</span></label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<select id="update_branch" class="form-control" name="branch"  placeholder="Branch"  />
																										<option value=''>Please Select Branch </option>
																										<?php $result2 = $myquery->query("SELECT * FROM `rm_system_branch` ORDER BY `branch_name` ASC");
																											while($row2 = $result2->fetch_assoc()){	
																										?>
																											<option value='<?php echo $row2['branch_name'];?>'><?php echo $row2['branch_name'];?> </option>
																										<?php }?>
																									</select>
																								</div>
																							</div>
																						</div>
																						
																						<div class="form-group">
																							<label for="name" class="cols-sm-2 control-label">Other Lending:</label>
																							<div class="cols-sm-10">
																								<div class="input-group">
																									<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																									<input type="text" class="form-control" name="o_lending" id="update_o_lending" placeholder="Other Lending" value="<?php echo $row['other_lending'];?>" />
																								</div>
																							</div>
																						</div>
																						
																							<div class="form-group">
																								<label for="name" class="cols-sm-2 control-label">Swindler Type:</label>
																								<div class="cols-sm-10">
																									<div class="input-group">
																										<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																										<select type="text" class="form-control" id="update_swindler_type" name="swindler_type" placeholder="Swindler Type"  />
																											<option value='Existing'>Existing </option>
																											<option value='Non existing'>Non Existing </option>
																											
																										</select>
																									</div>
																								</div>
																							</div>
																						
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



<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>


<script>
$(document).ready(function () {
$('#swind_id_get').DataTable({
            "ajax": {
                "url": "json_get_swindler.php", /* get the json and not needing to insert <td> */
                "dataSrc": "",
            },
            "columns": [
                { "data": "sss" },
                { "data": "surname" },
                { "data": "fname" },
                { "data": "mname" },
                { "data": "suffix" },
                { "data": "ptype" },
                { "data" : "branch"},
                { "data" : "o_lending"},
                { "data" : "swindler_type"},
                { "data" : "action"}
            ],
			"order": [
			[ 0, 'asc' ]
			
			]			
        });
	});
		
</script>

<script type="text/javascript">

$(document).ready(function(){

  $('#add-swindler-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/swindler_add.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
      dataType : 'json',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal({ message: "Creating folder....", text: "Adding Swindler....", icon: 'assets/images/loading.gif'});
	  },
      success:function(data){
        console.log(data);
	    swal("Success!", "New Swindler Successfully Added! </br> SSS Number:" + data['sss'] + " Congrats!", "success");
		$("#swind_id_get").DataTable().ajax.reload()
      },
      error:function(data){
        //Error Message == 'Title', 'Message body', Last one leave as it is
	    swal("Oops...", "Something went wrong :(", "error");
      }
    });
    e.preventDefault(); //This is to Avoid Page Refresh and Fire the Event "Click"
  });
});
</script>

<script type="text/javascript">

$(document).ready(function(){

  $('.update-swindler-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/swindler_update.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal({ message: "Creating folder....", text: "Updating Swindler....", icon: 'assets/images/loading.gif'});
	  },
      success:function(data){
        console.log(data);
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal("Success!", "Swindler Updated!", "success");
		$("#swind_id_get").DataTable().ajax.reload()
      },
      error:function(data){
        //Error Message == 'Title', 'Message body', Last one leave as it is
	    swal("Oops...", "Something went wrong :(", "error");
      }
    });
    e.preventDefault(); //This is to Avoid Page Refresh and Fire the Event "Click"
  });
});
</script>


<script>
$(document).ready(function(){
	$("#swind_id_get").on('click', '.getswind', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
		e.preventDefault();
		var id = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		
		$.ajax({
			url:'json_modal_swindler.php',
			method:'POST',
			data: {
				update_id: id  /* declare $_POST['update_id'] so you can get the pass data */
			},
			dataType: "json",
			success: function(data) {
				var myObject = data[0];   /* declare unique var like "myObject" and make encoded json like "data" then make array */
				console.log(myObject)
				
				$("#update_sss").val(myObject.sss);  /* set the datas so you can insert in html id="update_sss" and get the data encoded json */
				$("#update_swindler_surname").val(myObject.surname);
				$("#update_swindler_fname").val(myObject.fname);
				$("#update_swindler_mname").val(myObject.mname);
				$("#update_suffix").val(myObject.suffix);
				$("#update_ptype").val(myObject.ptype);
				$("#update_swindler_type").val(myObject.swindler_type).trigger('change');
				$("#update_branch").val(myObject.branch).trigger('change');
				$("#update_o_lending").val(myObject.o_lending);
				$("#update_update_sss").val(myObject.sss);	
				$("#update_swind_id").val(myObject.swind_id);	
			}
		});
	});
	
});

</script>






