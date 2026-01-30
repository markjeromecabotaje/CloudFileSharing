	
<?php
						
// operation
// collection
// accounting
// treasury
// verification
// timelogs
// marketing
// training
  //-------------------branches		
// alabang/						 
// antipolo/			 
// apalit/				 
// bagongsilang/		 
// bagumbong/			 
// balagtas/			 
// baliuag/				 
// binan/				 
// cabuyao/				 
// calamba/	
	//	-- 	10 --			 
// camarin/				 
// canlubang/			 
// centralmarket/		 
// cogeo/				 
// commonwealth/		 
// concepcion/			 
// dasma/				 
// deparo/				 
// kiko/				 
// lagro/	
	//	-- 	20 --			 
// malaria/				 
// mandaluyong/			 
// marikina/			 
// masinag/				 
// montalban/			 
// munoz/				 
// muzon/				 
// paliparan/			 
// pasay/				 
// philcoa/	
	// 	-- 	30 --			 
// project4/			 
// punta/				 
// rosario/				 
// sanmateo/			 
// sanpedro/			 
// sapangpalay/			 
// stamaria/			 
// starosa/				 
// sucat/				 
// tanauan/				 
// tandangsora/			 
// tungko/
	//	--	42 --

		
			
										//if (isset($_POST['login_Submit']) && !empty($_POST['login_userCode']) 
											//&& !empty($_POST['login_userPass'])) {
											include 'conndb.php';
												$result = $myquery->query("SELECT max(`branch_num`) as 'max'  FROM `rm_system_branch`")->fetch_assoc();
													
													echo $result['max']+2;
													
													$idBr = $result['max']+2;
											
												if (isset($_POST['submitReq'])) {

													$full_name = mysqli_real_escape_string($myquery, $_POST['full_name']);
													$dept = mysqli_real_escape_string($myquery, $_POST['dept']);
													$usercode = mysqli_real_escape_string($myquery, $_POST['usercode']);
													$driveid = mysqli_real_escape_string($myquery, $_POST['driveid']);
													
														
													$branchid = $idBr;
													$json = mysqli_real_escape_string($myquery, $_POST['json']);
													$apiemail = mysqli_real_escape_string($myquery, $_POST['apiemail']);
													$mainemail = "cfs.everfirst@gmail.com";
													$branchname = mysqli_real_escape_string($myquery, $_POST['branchname']);
													$address = mysqli_real_escape_string($myquery, $_POST['address']);
													$docdate = date("Y-m-d");	
													
														$insertQ = "INSERT INTO `rm_system_users` (`full_name`, `user_code`, `pword`, `department`, `docdate`, `drive_id`, `branch`) 
																							VALUES ('$full_name', '$usercode', '123', '$dept', '$docdate', '$driveid', '$branchid');";
																							
														$insertQ2 ="INSERT INTO `rm_system_driveinfo` (`drive_id`, `branch`,`gdrive_api_json`, `gdrive_api_email`, `gdrive_main_email`) 
																							VALUES ('$driveid', '$branchid', '$json', '$apiemail', '$mainemail');";
														$insertQ3 ="INSERT INTO `rm_system_branch` (`branch_id`, `branch_name`, `address`) 
																							VALUES ('$branchid', '$branchname', '$address');";								
																	
																							
													$myquery->query($insertQ2);
													$myquery->query($insertQ3);
													
													if($myquery->query($insertQ)) {
														$message = "Succesfully Added!";
														echo '<script language="javascript">';
														echo 'alert("'.$message.'")'; 
														echo '</script>';
														echo "<meta http-equiv='refresh' content='0'>";
													}
													else {
														$message = "Please contact your admin.";
														echo '<script language="javascript">';
														echo 'alert("'.$message.'")'; 
														echo '</script>'; 
														
													}
												}	
													
	
							
										?>

							<div class="modal fade" id="adduserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h2 id="exampleModalLabel">Input User</h5><br/>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<form action="adduser_modal.php" method="post" class="md-float-material">			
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
											
											<div class="modal-footer">
												<button type="button" style="background-color:blue;"class="btn btn-secondary"> <!--data-dismiss="modal"--> Add </button>
		
											</div>
										</div>
									</div>
								</div>
							</div>