<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	
  </head>

  <body>

<?php 
$ref = $_POST['search_cv_i'];
$sqlcv = $myquery->query("SELECT * FROM `disbursement` WHERE `name` LIKE '%$ref%' or `cv_num` LIKE '%$ref%' or `chk_num` LIKE '%$ref%' 
									OR `remarks` LIKE '%$ref%' OR `dateTime_created` LIKE '%$ref%' 
									OR `branch`LIKE '%$ref%' OR `added_by` LIKE '%$ref%' OR `status_branch` LIKE '%$ref%' OR `status_treasury` LIKE '%$ref%'
									OR `status_remarks` LIKE '%$ref%'")?>
<?php	while($row = $sqlcv->fetch_assoc()){	?>
		<tr>
			<td><?php echo $row['name']; ?></td>
			<td><?php echo $row['cv_num']; ?></td>
			<td><?php echo $row['chk_num']; ?></td>
			<td><?php echo number_format($row['amount'], 2, '.', ','); ?></td>
			<td><?php echo $row['remarks']; ?></td>
			<td><?php echo $row['dateTime_created']; ?></td>
			<td><?php echo $row['branch']; ?></td>
			<td><?php echo $row['added_by']; ?></td>
			<td><?php echo $row['status_branch']; ?></td>
			<td><?php echo $row['status_treasury']; ?></td>
			<td><?php echo $row['status_remarks']; ?></td>
			<td><button type='button' class='btn btn-success' data-toggle='modal' data-target='#update_cv<?php echo $row['id'];?>'>Update </button>
			
				<div id="update_cv<?php echo $row['id'];?>" class="modal fade test">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
									<h4 class="modal-title"> <?php echo "<button type='button' class='btn btn-success'>" .$row['cv_num'] ."</button>" ?> - CV Number</h4>								
							</div>															
							<div class="modal-body">
<!-- Update Body-->
								<div class="container">
								<div class="row justify-content-center">
									<div class="col-md-10">
										<div class="card">
											<div class="card-body">
												<form role="form" class="update-cv-form" method="post">
												
													<input type="text" class="form-control" name="s_id" value="<?php echo $row['id'];?>" hidden placeholder="Name" readonly />
													<div class="form-group">
														<div class="cols-sm-10">
															<label for="name" class="cols-sm-2 control-label">Name:</label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															<label for="name" class="cols-sm-8 control-label">CV Number:</label>
															<div class="input-group">
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="name_cv" value="<?php echo $row['name'];?>"  placeholder="Name"  />&nbsp&nbsp&nbsp&nbsp   
															<!-- -->
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="cv_num" value="<?php echo $row['cv_num'];?>"  placeholder="CV Number"  />
															</div>
														</div>
													</div>
													
													<div class="form-group">
														<div class="cols-sm-10">
															<label for="name" class="cols-sm-2 control-label">Check Number:</label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															<label for="name" class="cols-sm-8 control-label">Amount:</label>
															<div class="input-group">
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="chk_num" value="<?php echo $row['chk_num'];?>" placeholder="Check Number"  />&nbsp&nbsp&nbsp&nbsp 
																
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="amount"  value="<?php echo $row['amount'];?>" placeholder="Amount"  />
															</div>
														</div>
													</div>
																
													<div class="form-group">
														<div class="cols-sm-10">
															<label for="name" hidden class="cols-sm-2 control-label">Date Time:</label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															<label for="name" class="cols-sm-8 control-label">Added By:</label>
															<div class="input-group">
																<span class="input-group-addon"  hidden><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" hidden class="form-control" name="datetime_cv"  value="<?php echo $row['dateTime_created'];?>"  placeholder="Date Time"  />&nbsp&nbsp&nbsp&nbsp 
																
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="added_by"  value="<?php echo $row['added_by'];?>" placeholder="Added By"  />
															</div>
														</div>
													</div>
						
													<div class="form-group">
													
														<div class="cols-sm-10">
															<label for="name" class="cols-sm-2 control-label">Branch:</label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															<label for="name" class="cols-sm-8 control-label">Status Branch:</label>
															<div class="input-group">
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<select type="text" class="form-control" name="branch_cv" placeholder="Branch"  />
																	<option value=''>Please Select Branch </option>
																	<?php $result2 = $myquery->query("SELECT * FROM `rm_system_branch` WHERE `branches` = 'Y' ORDER BY `branch_name` ASC ");
																		while($row2 = $result2->fetch_assoc()){	
																	?>
																		<option value='<?php echo $row2['branch_name'];?>'><?php echo $row2['branch_name'];?> </option>
																	<?php }?>
																</select>&nbsp&nbsp&nbsp&nbsp 
																
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="status_branch" value="<?php echo $row['status_branch'];?>"  placeholder="Status Branch"  />
															</div>
														</div>
													</div>
															
													<div class="form-group">
														<div class="cols-sm-10">
															<label for="name" class="cols-sm-2 control-label">Status Treasury:</label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															<label for="name" class="cols-sm-8 control-label">Status Remarks:</label>
															<div class="input-group">
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="status_treasury"  value="<?php echo $row['status_treasury'];?>" placeholder="Status Treasury"  />
																
																<span class="input-group-addon"><i class="fa  fa" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="status_remarks" value="<?php echo $row['status_remarks'];?>" placeholder="Status Remarks"  />
															</div>
														</div>
													</div>
															
													<div class="form-group">
													
														<div class="cols-sm-10">
															<label for="name" class="cols-sm-2 control-label">Remarks:</label>
															<div class="input-group">
																<span class="input-group-addon"><i class="ti-comment-alt" aria-hidden="true"></i></span>
																<input type="text" class="form-control" name="remarks" value="<?php echo $row['remarks'];?>" placeholder="Remarks"  />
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
							<div class="modal-footer">
								
							</div>
							</div>
						</div>
					</div>	
				</div>
			</td>
		</tr>

<?php } ?>

	

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script>
$('#example').DataTable({
	 "order": [
	[ 0, 'asc' ]
	],
	 aLengthMenu: [
        [10,25, 50, 100, 200, -1],
        [10,25, 50, 100, 200, "All"]
    ],
  iDisplayLength: -1
});
</script>

<script type="text/javascript">

$(document).ready(function(){

  $('.update-cv-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/cv_update.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Creating folder....", text: "Updating Current CV....", icon: 'assets/images/loading.gif'});
		loading();
	  },
      success:function(data){
        console.log(data);
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal("Success!", "CV Updated!", "success");

		success("CV Updated!");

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



</body>
</html>