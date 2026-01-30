
<!-- Add New CV -->	
			<div class="modal fade" id="cv_create" role="dialog" aria-labelledby="cv_create" aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
					<div class="modal-header">
						<h2 class='p-1 rounded d-block' style='background-color:LightSeaGreen; color:white;'><strong>Adding New CV</strong></h2>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
						<div class="modal-body">
							<div class="container">
								<div class="row justify-content-center">
									<div class="col-md-10">
										<div class="card">
											<div class="card-body">
												<form role="form" id="add-cv-form" method="post">
															<div class="form-group">
																
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="name_cv" id="name_cv" placeholder="Name"  />&nbsp&nbsp&nbsp&nbsp   
																	<!-- -->	
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="cv_num" id="cv_num" placeholder="CV Number"  />
																	</div>
																</div>
															</div>
														
															
															<div class="form-group">
																
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="chk_num" id="chk_num" placeholder="Check Number"  />&nbsp&nbsp&nbsp&nbsp 
																		
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="amount" id="amount" placeholder="Amount"  />
																	</div>
																</div>
															</div>
															<input type="text" class="form-control" name="datetime_cv" id="datetime_cv" value="<?php echo date('m/d/Y h:i:s A');?>" placeholder="Date Time" hidden />	
															<div class="form-group">										
																<div class="cols-sm-10">
																	<div class="input-group">								
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="added_by" id="added_by" placeholder="Added By"  />
																	</div>
																</div>
															</div>
						
															<div class="form-group">
															
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<select type="text" class="form-control" name="branch" placeholder="Branch"  />
																			<option value=''>Please Select Branch </option>
																			<?php $result2 = $myquery->query("SELECT * FROM `rm_system_branch` ORDER BY `branch_name` ASC");
																				while($row = $result2->fetch_assoc()){	
																			?>
																				<option value='<?php echo $row['branch_name'];?>'><?php echo $row['branch_name'];?> </option>
																			<?php }?>
																		</select>&nbsp&nbsp&nbsp&nbsp 
																		
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="status_branch" id="status_branch" placeholder="Status Branch"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
															
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="status_treasury" id="status_treasury" placeholder="Status Treasury"  />
																		
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="status_remarks" id="status_remarks" placeholder="Status Remarks"  />
																	</div>
																</div>
															</div>
															
															<div class="form-group">
															
																<div class="cols-sm-10">
																	<div class="input-group">
																		<span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
																		<input type="text" class="form-control" name="remarks" id="remarks" placeholder="Remarks"  />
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
<!-- END Add New CV -->




<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>  -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>


<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script type="text/javascript">

$(document).ready(function(){

  $('#add-cv-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/cv_add.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Creating folder....", text: "Adding New CV....", icon: 'assets/images/loading.gif'});

		loading();
	  },
      success:function(data){
        console.log(data);
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal("Success!", "New CV Successfully Added!", "success");
		success("New CV Successfully Added!");
		
		setTimeout(function(){
			window.location.reload();
		},1500);
		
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