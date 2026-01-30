<?php
@ob_start();
@session_start();
?>
<html lang="en">

<head>
    <title>CFS v2.0</title>
    <!-- HTML5 Shim and Respond.js IE9 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- Meta -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="description" content="CodedThemes">
      <meta name="keywords" content=" Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
      <meta name="author" content="CodedThemes">
      <!-- Favicon icon -->
      <link rel="icon" href="assets/images/favicon.gif" type="image/x-icon">
      <!-- Google font--><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,800" rel="stylesheet">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="assets/css/bootstrap/css/bootstrap.min.css">
      <!-- themify-icons line icon -->
      <link rel="stylesheet" type="text/css" href="assets/icon/themify-icons/themify-icons.css">
      <!-- ico font -->
      <link rel="stylesheet" type="text/css" href="assets/icon/icofont/css/icofont.css">
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="assets/css/style.css">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
      <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
      <link rel="stylesheet" type="text/css" href="assets/css/select2.min.css">
	  
	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	 




	  <style>
			.filelistdown{
				display:none;
				}
			.showStorage {
				height: 100px;
				width: 50%;
			}
	

	  </style>
	
  </head>
  <body>
  
   
<?php
	include 'conndb.php';
	include 'cfs_functions.php';


	if (isset($_POST['login_Submit']) && !empty($_POST['login_userCode']) 
       && !empty($_POST['login_userPass'])) {
				
		include 'conndb.php';


			$login_userCode =  mysqli_real_escape_string($myquery, $_POST['login_userCode']);
			$login_userPass =  mysqli_real_escape_string($myquery, $_POST['login_userPass']);
			$dispRM_users = $myquery->query("Select * From `memo_users` T1 
												  LEFT JOIN `memo_access` T2 ON T1.`access_level` = T2.`access_id` 
														where T1.`user_name` = '$login_userCode' and T1.`password` = '$login_userPass'");			
			$auth_user = $dispRM_users->fetch_assoc();
               
			
			   if ($_POST['login_userCode'] == $auth_user['user_name'] && 
                  $_POST['login_userPass'] == $auth_user['password']) {
					  
				if(isset($_SESSION['memo_user_id']) || isset($_SESSION['memo_usercode'])) {
							unset($_SESSION["memo_user_id"]);
							unset($_SESSION["memo_usercode"]);
							unset($_SESSION['valid_memo'] 	);
							unset($_SESSION['timeout_memo'] );
							$_SESSION['valid_memo'] = true;
							$_SESSION['timeout_memo'] = time();
							$_SESSION['memo_user_id'] = $auth_user['docentry_m_users'];
							$_SESSION['memo_usercode'] = $auth_user['user_name'];
                  
							header("location: memo_list.php");
					}
				elseif(!isset($_SESSION['memo_user_id']) || !isset($_SESSION['memo_usercode'])) {
                  $_SESSION['valid_memo'] = true;
                  $_SESSION['timeout_memo'] = time();
                  $_SESSION['memo_user_id'] = $auth_user['docentry_m_users'];
                  $_SESSION['memo_usercode'] = $auth_user['user_name'];
                  
                  header("location: memo_list.php");
				  
					}
            }
			else {
                  echo "<script> 
									alert('Invalid Username or Password!'); 
								</script>";	
               }
	   }
			
	if(!isset($_SESSION['memo_user_id'])) {
		echo "Seems  like you're not login. <a href='index.php'><p style='color:red;'>Click here to login</p></a>";
	}
	
	
		
	
	
  ?>
   
    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">

            <nav class="navbar header-navbar pcoded-header" style="background-image: url('assets/images/white_generated.jpg');">
                <div class="navbar-wrapper">

                    <div class="navbar-logo" style="background-image: url('assets/images/white_generated.jpg');">
						<span class='p-2 rounded d-block' style='background-color:Orange; color:white;'><strong>Welcome <span style='color:IndianRed;'> </span> </br>to CFSv2! </strong></span>
                        <a class="mobile-menu" id="mobile-collapse" href="#!">
							
                            <i class="ti-menu"></i>
                        </a>
                        <a class="mobile-search morphsearch-search" href="#">
                            <i class="ti-search"></i>
                        </a>
                        
                        <a class="mobile-options">
                            <i class="ti-more"></i>
                        </a>
                    </div>

                    <div class="navbar-container container-fluid">
						
                        <ul class="nav-left">
							
							<li>
								<img src="assets/images/cfsv2.gif" width="130" height="80" class="img-responsive d-inline-block align-top" alt="">
							</li>
							
                        </ul>
                        <ul class="nav-right">	
						
							<li class="header-notification">
									<button type="submit" class="p-1 btn btn-grd-info" name="memologin" data-toggle='modal' data-target="#memologin"> 
										<h2><i style='margin-top:8px;' class='fa fa-fw icofont icofont-login'></i></h2>
										
									</button>				
							</li>
							<!--<li class="header-notification">
							<!--		<h4><span class="badge rounded-pill bg-primary p-2">Current Managing Drive:</span></h4>			
							<!--</li>
							<!--
							<!--<li class="header-notification">
							<!--		<button type="submit" class="p-1 btn btn-round btn-grd-danger" name="admin_button" data-toggle='modal' data-target="#admin_button"> 
							<!--			<h2><i style='margin-top:8px;' class='fa fa-fw icofont icofont-tools'></i></h2>
							<!--			
							<!--		</button>				
							<!--</li>
							<!--
							<!--<li class="header-notification">							
							<!--	<a href="#" class="dropdown-toggle" data-toggle="dropdown">
							<!--		<span class="badge bg-c-pink count"></span>
							<!--		<span class="ti-bell" style="font-size:24px;"></span>
							<!--	</a>
							<!--	<ul class="dropdown-menu show-notification"></ul>			
							<!--</li> -->
 
							<li class="user-profile header-notification">
                                <a href="#!">				
                                    <img src="assets/images/avatar.png" class="img-radius" alt="User-Profile-Image">
									<span></span>
                                    <i class="ti-angle-down"></i>
                                </a>
                                <ul class="show-notification profile-notification">
                                    
                                    <li>
                                        <a href="logout.php">
                                            <i class="ti-layout-sidebar-left"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>		
                        </ul>
                        
                    </div>
                </div>
            </nav>
           <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    <nav class="pcoded-navbar navbar-expand-lg navbar-light bg-light">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
						<div class="pcoded-inner-navbar main-menu bg-dark">
                            <div class="pcoded-navigatio-lavel"><h5 class="text-black-50 p-1"> Dashboard </h5></div>
                            <ul class="pcoded-item pcoded-left-item">
<!-- left navigation bar -->
								 <li class="list-group-item active">
                                    <a href="">
                                        <span class="pcoded-micon"><i class="ti-list-ol"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Memo List</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
								<?php $memo_user = $_SESSION['memo_user_id'];
										$sql_user = $myquery->query("SELECT * FROM `memo_users` WHERE `docentry_m_users` = '$memo_user'")->fetch_assoc();
										$user_group = $sql_user['user_group'];
										$access_level = $sql_user['access_level'];
										if($access_level == '302' || $access_level == '300') {?>
								<li class="list-group-item">
                                    <a class="list-group-item list-group-item-action" href="#addmemo" data-toggle="modal" data-target="#addmemo">
                                        <span class="pcoded-micon"><i class="ti-upload"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Upload New Memo</span>
                                    </a>
                                </li>
									<?php }?>
								
                            </ul>
							<div class="pcoded-navigatio-lavel"><h5 class="text-black-50 p-1"> <i class="ti-angle-double-left"> </i>File Sharing </h5></div>
                            <ul class="pcoded-item pcoded-left-item">
							 <li class="list-group-item">
                                    <a class="list-group-item list-group-item-action" href="rmsystems.php">
                                        <span class="pcoded-micon"><i class="ti-back-left"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">CFSv2</span>
                                    </a>
                                </li>
							</ul>
					

                         
						</div>
<!-- left end navigation bar -->  
                    </nav>
				<div class="pcoded-content">
				<div class="pcoded-inner-content">
					<!-- Main-body start -->
					<div class="main-body">
						<div class="page-wrapper">
						<!-- Page-header start -->
						
					
						<div class="page-header card">
								<div class="row align-items-end">
									<div class="col-lg-8">
										<div class="page-header-title">
											<i class="icofont icofont-file-document bg-c-blue"></i>
											<div class="d-inline">
												<h5><?php echo $_SESSION['memo_usercode'];?> Memo List</h5>
												<span class="text-lowercase"></span>
												<span class="text-nowrap"> *You may download or view any memo in the list*</span>
											</div>
										</div>
									</div>
								</div>
							</div>
								<div class="card">
									<div class="card-header">
										
									
										<span>Memo List</span>
									</div>
									<div class="card-block table-border-style p-3">
										<div class="table-responsive">
											<table class="table memolist" id="memolist">
												<thead>
													<tr>
													<!--		<th>File ID</th> -->
															<th style="color:red;">File Name</th>
															<th>Size</th>
													<!--		<th>User Group</th> -->
															<th>Date/Time Created</th>
															
													<!--		<th>Access Level</th> -->
															<th>Access List</th>
															<th>Download</th>
															<th>View</th>
													<!--	<th>Parent ID</th> -->
															<th>Action</th>

													</tr>
														</thead>
													</table>
												</div>
											</div>
									</div>
								
								
			
<!-- START upload new memo modal -->							
		 <div class="modal fade" id="addmemo" role="dialog" aria-labelledby="addmemo" aria-hidden="true">
		 	<div class="modal-dialog modal-lg" role="document">
		 		<div class="modal-content">
		 		<div class="modal-header">
		 			<h2 class='p-1 rounded d-block' style='background-color:IndianRed; color:white;'><strong>Uploading New Memo...</strong></h2>
		 			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		 			<span aria-hidden="true">&times;</span>
		 			</button>
		 		</div>
		 			<div class="modal-body">
		 						<div class="card">						
			<div class="container">
							<div class="row justify-content-center">
								<div class="col-md-8">
									<div class="card">
										<div class="card-body">
											<h5 class='p-3 rounded' style='background-color:SandyBrown; color:white;'><strong>*Choose which users you will be sharing the memo and select multiple memo files*</strong></h5>

											<form action="gdrive/classes/memo_upload.php" method="post" enctype="multipart/form-data" onSubmit="return validate();" class="md-float-material upload_form">
												
												
												<div class="input-group">
													<span class="md-line">Select user to share memo: </span> 
														<select class="form-control selectUser" name="selected_user[]" id="userlist_memo" multiple required />
																<?php $result2 = $myquery->query("SELECT * FROM `memo_users` ORDER BY `full_name` ASC");
																	while($row = $result2->fetch_assoc()){
																			if($row['user_group'] == '1000' || $row['user_group'] == '1005') { echo ""; }else {
																?>
																	<option value='<?php echo $row['user_group'];?>'><?php echo $row['full_name'];?> </option>
																			<?php }}?>
																
														</select>
												</div>
													
												<div class="input-group">
													<span class="md-line">Choose Files (max.20mb): &nbsp </span>
													<input type="file" name="file[]" id="file" class="file form-control" onchange="javascript:updateList()" multiple>
												</div>
												<div class="input-group">
													<div id="fileList"></div>
												</div> 						
													<input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>							
												
											 <div class="row m-t-30">                                                                          
											 <div class="col-md-12">																		    
														<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
																		Upload</button>
													</div>
												</form>
												
											<!--	<form action="massdelete.php" method="post">
											<!--	 <button type="submit" name="massdelete"> Delete All in Google Drive</button>
												<!--	</form>
									
													
						<!-- end modal body -->
													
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
<!-- END upload new memo modal -->	

<!-- START Delete File Modal -->
<div id="deletefile_modal" class="modal">
	<div class="vertical-alignment-helper">
	<div class="modal-dialog vertical-align-center">
		<div class="modal-content">

			<div class="row justify-content-center">
				<div class="col-md-8 ml-auto">
				<img src="assets/images/remove.gif" alt="Girl in a jacket" width="50%" height="150">				
				<h4 class="modal-title w-100">Are you sure?</h4>	
					
				</div>
			</div>

			<div class="modal-body">
					<div class="row justify-content-center">
					<div class="col-md-2">
							<h1 class="d-block"><i class="ti-files"> </i></h1>
					</div>
					<div class="col-md-6">
						<strong><h5 class="d-inline" style="color:red;" id="file_name">  </h5></strong>
					</div></br>
					<div class="col-md-8 ml-auto">
							<p class="d-inline" id="size">  </p></br>
							<p class="d-inline" id="created_date">  </p>
						
					</div>
				</div></br>
				<p>Do you really want to delete this file? This process cannot be undone.</p>
			

				
			</div>
				<form class="delete-memofile-form" role="form" method="post">
					<input type="text" name="file_id" id="file_id" class="file_id" hidden readonly>
						
				

					<div class="modal-footer justify-content-center">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
						<button type="submit" name="submit" id="closemodal" class="btn btn-danger">Delete</button>
					</div>
				</form>
		</div>
	</div>
</div>  
</div>

<!-- END delete file modal-->

<!-- START login for memo access -->	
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
												<form action="memo_list.php" method="post" class="md-float-material">
													
													<div class="auth-box">
														<div class="row m-b-20">
															
															<div class="col-md-10">
																
																<h3 class='p-3 rounded text-left' style='background-color:lightsalmon; color:white;'><strong>Login to access memo list</strong></h3> 
													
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
<!-- END login for memo access -->
			
<!-- Page-body end -->	
						</div>
					</div>

	 <!-- Main-body end -->
						
							
				<!-- Modal End -->
					<div id="styleSelector">

					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>


     

<script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
<script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>+


<!-- jquery slimscroll js -->
<script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="assets/js/modernizr/modernizr.js"></script>
<script type="text/javascript" src="assets/js/modernizr/css-scrollbars.js"></script>

<!-- classie js -->
<script type="text/javascript" src="assets/js/classie/classie.js"></script>
<!-- Custom js -->
<script type="text/javascript" src="assets/js/script.js"></script>
<script src="assets/js/pcoded.min.js"></script>
<script src="assets/js/demo-12.js"></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script>
$(document).ready(function(){
	$("#memolist").on('click', '.f_id', function(e) { 
		e.preventDefault();
		var id = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var size = e.target.getAttribute('data-filesize'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var name = e.target.getAttribute('data-filename'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		var created_date = e.target.getAttribute('data-datecreated'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */

	
		$("#file_id").val(id)
		$("#size").html("File Size: " + size)
		$("#created_date").html("Date Created: " + created_date)
		$("#file_name").html(name)
	});
	
});

</script>

<script>

   $(document).ready(function() {
    $(".selectUser").select2({
		dropdownParent: $("#addmemo")
	});
});
</script>

<script>
$('#closemodal').click(function() {
    $('#deletefile_modal').modal('hide');
});
</script>
<script type="text/javascript">

$(document).ready(function(){

  $('.delete-memofile-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/delete_memofile.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal({ message: "Retrieve file to delete....", text: "Retrieve file to delete....", icon: 'assets/images/loading.gif'});
		loading();
	  },
      success:function(data){
        console.log(data);
		
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    // swal("Success!", "File Deleted!", "success");
		success("File Deleted!");
		$("#memolist").DataTable().ajax.reload()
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
function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';

    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

    const i = Math.floor(Math.log(bytes) / Math.log(k));

    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

</script>

 <script>
$('input#file').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList');
	
  for (var i = 0; i < imageArr.files.length; i++){
     var imageSize = imageArr.files[i].size;
     var imageName = imageArr.files[i].name;
     if (imageSize > 20971520){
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
	alert('Max File Size is 20mb');
	document.getElementById('file').value = "";
	output.innerHTML = "<span class='text-danger'>Please choose again.</span>"
    }
  if (parseInt(imageArr.files.length)>6){
         alert("You can only upload a maximum of 6 files");
			document.getElementById('file').value = "";
			output.innerHTML = "<span class='text-danger'>*You can only select up to 6 Files</span>"
        }
});  
</script>

 <script>
function validate() {
	var userlist = $("#userlist_memo");
	var file = $("#file");
	if(userlist.val() == '')
    {
        alert('Please select which users can view the memo.');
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
function updateList() {
    var input = document.getElementById('file');
    var output = document.getElementById('fileList');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>


<script>
$(document).ready(function () {
$('#memolist').DataTable({
            "ajax": {
                "url": "memo_filelist_json.php", /* get the json and not needing to insert <td> */
                "dataSrc": "",
            },
            "columns": [
               /* { "data": "fileid" }, */
                { "data": "filename" },
                { "data": "size" },
               /* { "data": "user_group" }, */
                { "data": "datetime_c" },
              
                /* { "data": "a_level" },*/
                { "data": "access_list" },
                { "data": "download" },
                { "data": "view" },
                /* { "data" : "parent_id"},*/
                { "data" : "action"}
            ],
			"order": [
			[ 0, 'asc' ]
			
			]			
        });
	});
		
</script>

</body>

</html>
