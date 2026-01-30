		
<!-- Create Folder Modal -->	
			<div class="modal fade" id="memologin" role="dialog" aria-labelledby="memologin" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
					<div class="modal-header">
						<h2 class='p-1 rounded d-block' style='background-color:SandyBrown; color:white;'><strong>Access Memo List...</strong></h2>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
						<div class="modal-body">
							 <section class="p-fixed d-flex text-center" style="background-image: url('assets/images/mm.jpg'); background-repeat: no-repeat;">
								<!-- Container-fluid starts -->
								<div class="container">
								
										<div class="col-sm-8">
											<!-- Authentication card start -->
											<div class="login-card card-block auth-body mr-auto ml-auto">
												<form action="rmsystems.php" method="post" class="md-float-material">
													
													<div class="auth-box">
														<div class="row m-b-20">
															
															<div class="col-md-10">
																
																<h3 class='p-3 rounded text-left' style='background-color:lightsalmon; color:white;'><strong>*Maintenance*</strong></h3> 
													
															</div>
														</div>
														<hr/>
														<div class="input-group">
															<span class="input-group-addon"><i class="ti-user"></i></span>
															<input type="text" class="form-control" name="login_userCode" placeholder="Usercode" required>
														</div>
														<div class="input-group">
															<span class="input-group-addon"><i class="ti-lock"></i></span>
															<input type="password" class="form-control" name="login_userPass" placeholder="Password" required>
														</div>
														
													
															<input type="text" class="form-control" id="date" name="date" placeholder="DateTime" hidden>
															<span class="md-line"></span>
													   
														
														<!--<div class="row m-t-25 text-left">
														<!--    <div class="col-sm-7 col-xs-12">
														<!--        <div class="checkbox-fade fade-in-primary">
														<!--            <label>
														<!--                <input type="checkbox" value="">
														<!--                <!--<span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span> -->
														<!--               <!-- <span class="text-inverse">Remember me</span> -->
														<!--            </label>
														<!--        </div>
														<!--    </div>
														<!--    <div class="col-sm-5 col-xs-12 forgot-phone text-right">
														<!--        <!-- <a href="auth-reset-password.html" class="text-right f-w-600 text-inverse"> Forgot Your Password?</a> -->
														<!--    </div>
														<!--</div> -->
														<div class="row m-t-30">
															<div class="col-md-12">
																<button type="submit" name="login_Submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">Sign in</button>
																<button type="submit" name="datebtn" id="datebtn" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" hidden>Date Sample</button>
															</div>
														</div>
														<hr/>
														<div class="row">
															<!--<div class="col-md-10">
															<!--	<p class="text-inverse text-left m-b-4">Thank you and enjoy our file sharing system,</p>
															<!--	<p class="text-inverse text-left"><b>FMC IT Team.</b></p>
															<!--</div> -->
													   
														</div>

													</div>
												</form>
												<!-- end of form -->
											</div>
											<!-- Authentication card end -->
										</div>
										<!-- end of col-sm-12 -->
								
									<!-- end of row -->
								</div>
								<!-- end of container-fluid -->
							</section>		
						</div>
					</div>
				</div>
			</div>
<!-- End Create Folder Modal -->