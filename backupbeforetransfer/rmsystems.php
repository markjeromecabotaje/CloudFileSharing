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
	  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" name="mobile-web-app-capable" content="yes"/>
		<meta name="mobile-web-app-capable" content="yes">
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
	  <style>
			.filelistdown{
				display:none;
				}
			.showStorage {
				height: 100px;
				width: 50%;
			}
			span:hover {
				background-color: #C7E9FE;
				}
			.loader{
			  position: fixed;
			  left: 0px;
			  top: 0px;
			  width: 100%;
			  height: 100%;
			  opacity:0.7;
			  z-index: 9999;
			  background: url('//c.tenor.com/u6KPUJfBVuAAAAAC/loading-pending.gif') 
						  50% 50% no-repeat rgb(249,249,249);
			}

	  </style>
	
  </head>

  <body>
  
  
<?php
	include 'conndb.php';
	
	
$msg = '';
include 'conndb.php';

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
                  $_SESSION['valid_memo'] = true;
                  $_SESSION['timeout_memo'] = time();
                  $_SESSION['memo_user_id'] = $auth_user['docentry_m_users'];
                  $_SESSION['memo_usercode'] = $auth_user['user_name'];
                  
                  header("location: memo_list.php");
				  
               }else {
                  echo "<script> 
									alert('Invalid Username or Password!'); 
								</script>";	
               }
            }
	
	if(!isset($_SESSION['cfsv2_id'])) {
		echo "Seems  like you're not login. <a href='index.php'><p style='color:red;'>Click here to login</p></a>";
	}
	
	else {
		
		$getID = $_SESSION['cfsv2_id'];
		
		$queryUser = $myquery->query("Select * From `rm_system_users` T1 
										LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
										LEFT JOIN `rm_system_branch` T3 ON T2.`branch` = T3.`branch_id` 
													where T1.`users_num` = '".$getID."'");
		$dispUser = $queryUser->fetch_assoc();
		
		
			require __DIR__ . '/gdrive/vendor/autoload.php';

		$client = new Google_Client();
		$client->setApplicationName('Google Drive API PHP Quickstart');
		$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
		//('gdrive/json/'.$_SESSION['json'] .'.json');
		$client->setScopes(Google_Service_Drive::DRIVE);
		$client->setSubject($_SESSION['json_email']);
		//($_SESSION['json_email']);
		

		$client->setAccessType('offline');
									
		$service = new Google_Service_Drive($GLOBALS['client']);
		
			$root['pageSize'] = 1;
			$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
			$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
			@$rootfolder = $service->files->listFiles($root);
	
  ?>
  
    <!-- Pre-loader start -->

    <!-- Pre-loader end -->
		
	<div class="loader">
	  <div class="loader-wheel"></div>
	  <div class="loader-text"></div>
	</div>
	
	
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">

            <nav class="navbar header-navbar pcoded-header" style="background-image: url('assets/images/white_generated.jpg');">
                <div class="navbar-wrapper">

                    <div class="navbar-logo" style="background-image: url('assets/images/white_generated.jpg');">
						<span class='p-2 rounded d-block' style='background-color:Orange; color:white;'><strong>Welcome <span style='color:IndianRed;'> <?php echo $dispUser['user_code'];?></span> </br>to CFSv2! </strong></span>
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
							<?php include 'mystorage.php';?>
                        </ul>
                        <ul class="nav-right">	
							<?php if (isset($_GET['num']) && isset($_GET['toupload'])) {?>
									<?php $num = $_GET['num']; $toupload = $_GET['toupload']; echo "<script> 
													alert('Succesfully Uploaded ".$num." files and shared with : ".$toupload."'); 
												</script>";	?>
							
							<?php }?>
							<?php if(isset($_SESSION['admin'])) {?>
							<li class="header-notification">
									<h4><span class="badge rounded-pill bg-primary p-2">Current Managing Drive: <?php echo $_SESSION['json'];?></span></h4>			
							</li>
							
							<li class="header-notification">
									<button type="submit" class="p-1 btn btn-round btn-grd-danger" name="admin_button" data-toggle='modal' data-target="#admin_button"> 
										<h2><i style='margin-top:8px;' class='fa fa-fw icofont icofont-tools'></i></h2>
										
									</button>				
							</li>
							<?php }?>
							<li class="header-notification">							
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<span class="badge bg-c-pink count"></span>
									<span class="ti-bell" style="font-size:24px;"></span>
								</a>
								<ul class="dropdown-menu show-notification" style=" height: 600%; width: 320%; overflow:auto;"></ul>				
							</li>

							<li class="header-notification">							
								&nbsp			
							</li>
							<li class="header-notification">							
								&nbsp			
							</li>
							<li class="header-notification">							
								&nbsp			
							</li>
 
							<li class="user-profile header-notification">
                                <a href="#!">				
                                    <img src="assets/images/avatar.png" class="img-radius" alt="User-Profile-Image">
									<span><?php echo $dispUser['user_code'];?></span>
                                    <i class="ti-angle-down"></i>
                                </a>
                                <ul class="show-notification profile-notification">
                                    <li>
										<i class="ti-book"></i>&nbsp&nbsp<?php echo $dispUser['gdrive_api_email'];?>
                                    </li>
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
						<div class="pcoded-inner-navbar main-menu" style="background-image: url('assets/images/21.jfif');background-repeat: no-repeat; height:100%;">
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Dashboard</div>
                            <ul class="pcoded-item pcoded-left-item">
<!-- left navigation bar -->
								 <li class="list-group-item <?php if(isset($_GET['mydrive']) && !isset($_GET['advancedsearch'])) { echo "active"; } else { echo "";}?>">
                                    <a href="<?php echo "rmsystems.php?mydrive";?>">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">My Drive</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
								
                                 <li class="list-group-item <?php if(!isset($_GET['mydrive']) && !isset($_GET['advancedsearch']) && !isset($_GET['cv_checking'])) { echo "active"; } else { echo "";}?>">
                                    <a href="index.php">
                                        <span class="pcoded-micon"><i class="ti-sharethis "></i><b></b></span>
											<span class="pcoded-mtext">Shared With Me</span>
                                        <span class="pcoded-mcaret"></span>	
                                    </a>
                                </li>
								
								<li class="list-group-item <?php if(!isset($_GET['mydrive']) && isset($_GET['advancedsearch'])) { echo "active"; } else { echo "";}?>">
                                    <a class="list-group-item list-group-item-action" href="<?php echo "rmsystems.php?advancedsearch";?>">
                                        <span class="pcoded-micon"><i class="ti-search"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Advanced Search</span>
                                    </a>
                                </li>
								
								
									
								<li class="list-group-item">
                                    <a class="list-group-item list-group-item-action" href="#swind" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#swind">
                                        <span class="pcoded-micon"><i class="ti-flag-alt-2"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Swindlers</span>
                                    </a>
                                </li>
								<li class="list-group-item" hidden>
									 <a class="list-group-item list-group-item-action" <?php if (!isset($_SESSION['memo_user_id'])){ ?>href="#memologin" data-toggle="modal" data-target="#memologin" <?php } else {?> href="memo_list.php" <?php }?>>
										<span class="pcoded-micon"><i class="ti-pin-alt"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Access Memo List</span>
									</a>
								</li>
			
						
								<li class="list-group-item <?php if(isset($_GET['cv_checking'])) { echo "active"; } else { echo "";}?>">
                                    <a class="list-group-item list-group-item-action" href="<?php echo "rmsystems.php?cv_checking";?>">
                                        <span class="pcoded-micon"><i class="ti-check-box"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">CV Checking</span>
                                    </a>
                                </li>
						
								<?php if (isset($_SESSION['admin'])) {?>
								<li class="list-group-item">
									<a href="gdrive/list.php">
										<span class="pcoded-micon"><i class="ti-list"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main">Google Drive All List</span>
										<span class="pcoded-mcaret"></span>
									</a>
								</li></br>
								
								 <li class="">
                                     <form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
                                         <span class="pcoded-micon"><b></b></span>
								 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="submit" class="myBtn left-navi-modal2 btn btn-grd-primary" name="g_createfolders" data-toggle='modal' data-target="#gdriveCF"> 
								 				<span class="pcoded-mtext" data-i18n="nav.dash.main">Create Root Folder</span>
								 			</button>	
                                         <span class="pcoded-mcaret"></span>
                                     </form>							 
                                 </li>
								 <?php } else { echo "</br>"; }?>
<!-- Button trigger modal -->			
						<?PHP if (isset($_SESSION['cfsv2_id'])) {?>
								<!-- <li class="">						
								<!-- 		&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="button" class="myBtn left-navi-modal btn btn-grd-primary " data-toggle="modal" data-target="#adduserModal"> 
								<!-- 				<span class="pcoded-mtext" data-i18n="nav.dash.main">Add User</span>
								<!-- 		</button>	
								<!-- 		
								<!--  </li></br>	-->
								 
								  <li class="">				
										<form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
										&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="submit" class="left-navi-modal2 btn btn-grd-primary" id='upload_share' name="g_upload" data-toggle='modal' data-target="#gdriveModal" data-id="Hello"> 
												<i class='icofont icofont-upload-alt'></i>
												<span class="pcoded-mtext" data-i18n="nav.dash.main">Upload Files & Share</span>
											</button>	
										</form>
								 </li>	
                            </ul>
							<div class="pcoded-navigatio-lavel" data-i18n="nav.category.forms">Memo</div>
							<ul class="pcoded-item pcoded-left-item">
								<li class="list-group-item">
									 <a class="list-group-item list-group-item-action" <?php if (!isset($_SESSION['memo_user_id'])){ ?> href="#memologin" data-toggle="modal" data-target="#memologin" <?php } else {?> href="memo_list.php" <?php }?>>
										<span class="pcoded-micon"><i class="ti-pin-alt"></i><b></b></span>
											<span class="pcoded-mtext" data-i18n="nav.dash.main"> <span class="text-danger">*</span> Access Memo List &nbsp  <span class="text-danger"> (<h5 class="d-inline"><i class="icofont icofont-repair"></i></h5>) </span></span>
									</a>
								</li>
							</ul>
						<?php } ?>
<!-- End Trigger Modal -->

<!-- left end navigation bar -->                           
						</div>
                    </nav>
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
								<!-- Page-header start -->
							
								<!-- Owned Google Drive -->
								<?php if(isset($_GET['mydrive']) && !isset($_GET['id'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-home bg-c-blue"></i>
													<div class="d-inline">
														<h4>My Drive</h4>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<h4 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>My Drive</strong></h3>
												<!-- <div class="card-header-right">    <ul class="list-unstyled card-option">        <li><i class="icofont icofont-simple-left "></i></li>        <li><i class="icofont icofont-maximize full-card"></i></li>        <li><i class="icofont icofont-minus minimize-card"></i></li>        <li><i class="icofont icofont-refresh reload-card"></i></li>        <li><i class="icofont icofont-error close-card"></i></li>    </ul></div>
												  -->
												<h4>List of your uploaded folders/files</h4>
												<span>*Click on a folder name to check subfolder dates</span>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="owned" style="width:100%;">
														<thead>
															<tr>
																	<th style="width:5%;">Folder Name</th>
																	<th style="width:5%;">Permission Info</th>
															</tr>
																</thead>
																
																		<?php include 'drivelist_owned.php';?>
													
																
														</div>
													</div>
											</div>
											
									
								<?php }?>
								<!-- Owned Google Drive END-->
								
								
							
								<!-- Shared Google Drive -->
								<?php if(!isset($_GET['mydrive']) && !isset($_GET['shared']) && !isset($_GET['advancedsearch']) && !isset($_GET['cv_checking'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-share bg-c-orenge"></i>
													<div class="d-inline">
														<h4>Shared With Me</h4>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<h4 class='p-3 rounded' style='background-color:lightsalmon; color:white;'><strong>Click the name of the branch to see their shared folders & files. </strong></h3>
												<span>*This shared drive does not decrease your current drive storage</span>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table table-striped" id="example" style="width:100%;">
														 <thead class="thead-light">
															<tr>
																	<th style="width:1%;">Branch List</th>
															</tr>
																</thead>
																<tbody>		
																		<?php include 'drivelist_shared.php';?>
													
																</tr>
																</tbody>
															</table>
														</div>
													</div>
											</div>
								<?php }?>
								
								<!-- Advaced Search -->
								<?php if(isset($_GET['advancedsearch'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-search ui-search bg-c-green"></i>
													<div class="d-inline">
														<h4>Advanced Search</h4>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<h4 class='p-3 rounded' style='background-color:seagreen; color:white;'><strong>You can search in this tab all the files available in all Drive.</strong></h3>
												<span>*View & Download only</span>
											</div>
										 <form action="<?php echo "rmsystems.php?advancedsearch&&name";?>" method="POST"> 
												<div class="pcoded-search">
													<span class="searchbar-toggle"> </span>
													<div class="pcoded-search-box p-3">
														<div class="col-sm-3">
															
														<input type="text" placeholder="Type File Name Here" name="searchName" class="form-control">
															<span class="search-icon"><i class="ti-search" aria-hidden="true"></i></span>
														<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" >
																		Check File Name
																		in Drive</button>				
														</div>	
													</div>
												</div>
										</form>
														<button type="button" name="download_btn" class="download_btn btn btn-grd-success w-25" >
																		Download All Checked</button>

											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example" style="width:100%;">
														<thead>
															<tr>
																	<th style="width:5%;">Select All <input type='checkbox' id='selectall_po'></input></th>
																	<th style="width:20%;color:red;">File Name</th>
																	<th style="width:5%; text-align:center;">File Size</th>
																	<th style="width:10%;text-align:center;">Date & Time Uploaded</th>
																	<th style="width:5%; text-align:center;">Shared?</th>
																	<th style="width:20%;text-align:center;">File Owner</th>
																	<th style="width:5%;text-align:center;">Download</th>
																	<th style="width:5%;text-align:center;">View</th>
															</tr>
																</thead>
																<tbody>	
																	<?php if(isset($_POST['searchName'])) {?>
																		<?php include 'advanced_search.php';?>
																	<?php }?>
														
																</tbody>
															</table>
														</div>
													</div>
										</div>
								<?php }?>
							<!-- END Advaced Search -->	
								
								
								<?php if(isset($_GET['cv_checking'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-checked" style="background-color:LightSeaGreen;"></i>
													<div class="d-inline">
														<h4>CV Checking</h4>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<h4 class='p-3 rounded' style='background-color:LightSeaGreen; color:white;'><strong>You can check all the list of CV here by typing any reference.</strong></h3>
											</div>
											
										<div class="row">
                                            <div class="col-sm-12"> 
                                                    <div class="card-block">
                                                        <div class="row">
                                                            <div class="col-sm-12 col-xl-4">
                                                                <h4 class="sub-title">Search CV</h4>
																	<form action="<?php echo "rmsystems.php?cv_checking&&cvsearch";?>" method="POST"> 
																	<div class="input-group">
																		<span class="input-group-addon"><i class="ti-search"></i></span>
																		<input type="text" placeholder="Type CV here" name="search_cv_i" class="form-control" required>
																	</div>
																		<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">Search CV</button>
																	</form>
															</div>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
															
                                                            <div class="col-sm-10 col-xl-1">
                                                                <h4 class="sub-title">Add New CV</h4>
																	<button type="submit" name="submit" class="btn btn-success btn-md btn-block waves-effect text-center m-b-15" data-toggle="modal" data-target="#cv_create" >
																	<h5><i class="ti-plus p-3"></i></h5></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>	
		<!-- CV List -->
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example" style="width:100%;">
														<thead>
															<tr>
																	<th style="width:20%;color:red;">Name</th>
																	<th style="width:20%;color:red;">CV Number</th>
																	<th style="width:5%; text-align:center;">Check Number</th>
																	<th style="width:10%;text-align:center;">Amount</th>
																	<th style="width:5%; text-align:center;">Remarks</th>
																	<th style="width:20%;text-align:center;">Date & Time Created</th>
																	<th style="width:5%;text-align:center;">Branch</th>
																	<th style="width:5%;text-align:center;">Added By</th>
																	<th style="width:5%;text-align:center;">Status Branch</th>
																	<th style="width:5%;text-align:center;">Status Treasury</th>
																	<th style="width:5%;text-align:center;">Status Remarks</th>
																	<th style="width:5%;text-align:center;">Option</th>
															</tr>
																</thead>
																<tbody>	
																	<?php if(isset($_POST['search_cv_i'])) {?>
																		<?php include 'cv_checking.php';?>
																	<?php }?>
																</tr>
																</tbody>
															</table>
														</div>
													</div>
		<!-- END CV List -->
												<?php include 'cv_add_modal.php';?>
								
												</div>
								<?php }?>
								
								
								
								
								<?php if(isset($_GET['mydrive']) && isset($_GET['id'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-home bg-c-blue"></i>
													<div class="d-inline">
														<h5><?php 
														$file['name'] = $_GET['foldername'];
														echo  "Sharing with branch : </h5>";
														echo "<h3 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>";
														echo folder_to_rename($file['name']); if (isset($_GET['customfname'])) { echo "</br> *Folder Name* : ".$_GET['customfname'].""; }
														echo  "</strong></h3>";
														
																 ?>
														<span class="text-lowercase"></span>
														<span class="text-nowrap">*Note: The ff. folders contains files that you uploaded and shared with this branch</span>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<a href="rmsystems.php?mydrive">
												<h4><i class="ti-arrow-left"></i><strong>My Drive</strong></h4>
												</a>
												<span>*Click the date link to view your uploaded files inside</span>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example">
														<thead>
															<tr>
																	<th>Folder Name</th>
																	<th>Check Files</th>

															</tr>
																</thead>
																<tbody>		
																		<?php include "get_owned_folder.php";?>
													
																	
														</div>
													</div>
											</div>
								<?php }?>
								
								
	

					
					<!-- Modal -->
					
								<?php 	if (isset($_SESSION['admin'])) {?>
								<?php 		include 'gdrive_createfolder.php'; 
											include 'admin_modal.php'; 	
								}?>
	  
								<?php include 'gdrive_modal.php';?>
								<?php include 'memo_login_modal.php';?>
										
										<?php include 'swindlers.php'; ?>
										
										<?php if(!isset($_GET['mydrive']) && isset($_GET['shared']) && !isset($_GET['id'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-share bg-c-orenge"></i>
													<div class="d-inline">
														<h4><?php 
														$folder_shared_by = $_GET['gdrive_email'];
														/* echo "Shared by ". retrieve_name($folder_shared_by) . ""; */
														echo "Shared by ". folder_from_rename("from" . str_replace(' ', '', retrieve_name($folder_shared_by))) . "";
																 ?></h4>
														<span>*Note: Does not decrease your current drive storage</span>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<a href="rmsystems.php">
												<h4><i class="ti-arrow-left"></i><strong>Branch Folders</strong></h4>
												</a>
												<span>*Click the date link to view files inside</span>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example">
														<thead>
															<tr>
																	<th>Shared Folder Name</th>
																	<th>File Owner</th>

															</tr>
																</thead>
																<tbody>		
																		<?php include "drivelist_shared_mainfolder.php";?>
													
																	
														</div>
													</div>
											</div>
								<?php }?>
								
										<?php if(!isset($_GET['mydrive']) && isset($_GET['shared']) && isset($_GET['id'])) {?>
									<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-share bg-c-orenge"></i>
													<div class="d-inline">
														<h4><?php 
														$folder_shared_by = $_GET['email'];
														/* echo "Shared by ". retrieve_name($folder_shared_by) . "</br>"; */
														echo "Shared by ". folder_from_rename("from" . str_replace(' ', '', retrieve_name($folder_shared_by))) . "</br>";
														if (isset($_GET['customfname'])) { 
														echo "<a class='btn btn-large' style='background-color:LightCoral;'><h4 style='color:white;'><strong>*Folder Name* : ".$_GET['customfname']."</strong></h4></a></br>";
														 }
																 ?>
														
														<span>*Note: Does not decrease your drive storage</span>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<a href="rmsystems.php">
												<h4><i class="ti-arrow-left"></i><strong>Branch Folders</strong></h4>
												</a>
												<span>*Click the date link to view files inside</span>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example">
														<thead>
															<tr>
																	<th>Folder Name</th>
																	<th>Check Files</th>

															</tr>
																</thead>
																<tbody>		
																		<?php include "get_shared_folder.php";?>
													
																	
														</div>
													</div>
											</div>
								<?php }?>

 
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

<?php }?>

<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>
<script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
<script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>


<script language="javascript" type="text/javascript">
function getPath() {
var Form = document.forms['frm_upload'];
var inputName = Form.elements['file1'].value;

var imgPath = inputName;
Form.elements['file_src'].value = imgPath;
}
</script>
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
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

   $(document).ready(function() {
	   
	     $(".loader").hide();
		 
    $(".emailAddress").select2({
		dropdownParent: $(".getpermit")
	});
});
</script>



<script>
[].slice.call(document.querySelectorAll('.toggleDetails')).forEach(function(e){e.onclick = function(){
	this.parentElement.querySelector('.details').classList.toggle('filelistdown')
}})

</script>

<script>
$(document).ready(function(){
 
 function load_unseen_notification(view = '')
 {
  $.ajax({
   url:"fetch.php",
   method:"POST",
   data:{
	   view:view
	},
   dataType:"json",
   success:function(data)
   {
    $('.dropdown-menu').html(data.notification);
    if(data.unseen_notification > 0)
    {
     $('.count').html(data.unseen_notification);
    }
   }
  });
 }
 
 load_unseen_notification();
 
 
 $(document).on('click', '.dropdown-toggle', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });
 
 setInterval(function(){ 
  load_unseen_notification(); 
 }, 5000);
 
});
</script>


<script type="text/javascript">

$(document).ready(function(){

  $('#createfolder-form-pb').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/createfolder_perbranch.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal({ message: "Creating folder....", text: "Creating Folder....", icon: 'assets/images/loading.gif'});
	  },
     success:function(data){
       console.log(data);
       //Success Message == 'Title', 'Message body', Last one leave as it is
		swal("Success!", "Folder Successfully Created! Refreshing page...", "success"); 
		window.location.reload();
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


</body>

</html>
