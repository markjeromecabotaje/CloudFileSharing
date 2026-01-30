<?php
@ob_start();
@session_start();
?>
<html lang="en">

<head>
	<?php 
		include 'include/header.php';
		include 'include/style.php';
	?>

	<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>	 -->
</head>
<body>
  
	<?php
		include 'conndb.php';
		$msg = '';

		if(!isset($_SESSION['cfsv2_id'])) {
			echo "It appears that you are not logged in. <a href='index.php'><p style='color:red;'>Click here to login</p></a>";
		}
		else {
			require __DIR__ . '/gdrive/vendor/autoload.php';

			$getID = $_SESSION['cfsv2_id'];
				
			$queryUser = $myquery->query("Select * From `rm_system_users` T1 
											LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
											LEFT JOIN `rm_system_branch` T3 ON T2.`branch` = T3.`branch_id` 
														where T1.`users_num` = '".$getID."'");
			$dispUser = $queryUser->fetch_assoc();

				// Adjustment new storage
				if($_SESSION['new_storage'] == '1'){
					$client = new Google_Client();
					$client->setApplicationName('Google Drive API PHP Quickstart');
					$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
					//('gdrive/json/'.$_SESSION['json'] .'.json');
					$client->setScopes(Google_Service_Drive::DRIVE);
					$client->setSubject('ef-cfsv2@efcfsv2.net');
					//($_SESSION['json_email']);
					$client->setAccessType('offline');
												
					$service = new Google_Service_Drive($GLOBALS['client']);
					//change  CFS folder here if exist
					$root['pageSize'] = 1;
					$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='{$_SESSION['full_name']}' and trashed=false";
					$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
					@$rootfolder = $service->files->listFiles($root);

				// End of new storage
				}else{
					$client = new Google_Client();
					$client->setApplicationName('Google Drive API PHP Quickstart');
					$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
					//('gdrive/json/'.$_SESSION['json'] .'.json');
					$client->setScopes(Google_Service_Drive::DRIVE);
					$client->setSubject($_SESSION['json_email']);
					//($_SESSION['json_email']);
					$client->setAccessType('offline');
												
					$service = new Google_Service_Drive($GLOBALS['client']);
					//change  CFS folder here if exist
					$root['pageSize'] = 1;
					$root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
					$root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
					@$rootfolder = $service->files->listFiles($root);
				}
	?>
  
    <!-- Pre-loader start -->
	<div class="loader">
	  <div class="loader-wheel"></div>
	  <div class="loader-text"></div>
	</div>
    <!-- Pre-loader end -->
	
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
	 
			<!-- NavBar -->
            <?php include 'include/navbar.php'; ?>

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    <nav class="pcoded-navbar navbar-expand-lg navbar-light bg-light">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
						<div class="pcoded-inner-navbar main-menu" style="background-image: url('assets/images/21.jfif');background-repeat: no-repeat; height:100%;">
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Dashboard</div>
                            <ul class="pcoded-item pcoded-left-item">

								<!-- Left Navigation Bar -->
								<?php include 'include/sidebar.php'; ?>

								<!-- Button trigger modal -->			
								<?php include 'include/sidebar_action.php'; ?>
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
								<?php if(isset($_GET['reports']) && isset($_GET['subtimelogs'])) { 
											include 'reports_subtimelogs.php';
									}		
								?>


								<!-- My Drive Start -->
								<?php include 'components/mydrive.php'; ?>

								<?php include 'components/mydriveowned_folder.php';?>
								<!-- My Drive End -->

								<!-- Owned Google Drive END-->
								
								
							
								<!-- Shared Google Drive -->
								<?php if(!isset($_GET['mydrive']) && !isset($_GET['shared']) && !isset($_GET['advancedsearch']) && !isset($_GET['cv_checking']) && !isset($_GET['reports']) && !isset($_GET["admin_storagelist"])) {?>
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
											
											<?php 
											// if($_SESSION['cfsv2_id'] == '174'){
												include 'components/shared_department_recent.php';
											// }else{
											// 	include 'drivelist_shared.php';
											// }
											?>
													
								<?php }?>
								
									<?php 	if(isset($_GET['admin_storagelist'])) {
												include('admin_storagelist.php');
											}
									?>
									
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
												<!--<span>*View & Download only</span>-->
											</div>
										 <form action="<?php echo "rmsystems.php?advancedsearch&&name";?>" method="POST"> 
												<div class="pcoded-search">
													<span class="searchbar-toggle"> </span>
													<div class="pcoded-search-box p-3">
													<fieldset class="form-group border border-secondary ">
														<legend class="scheduler-border text-center"> <strong class="text-primary">SEARCH FILTER</strong></legend>
														<div class="card-header row gutters-5">
														
																
																
																<div class="col-lg-4">
																		<div class="form-outline">
																			<select class="form-control form-control-sm filtero" id="voted_or_filter_date">
																				<option style="text-align:center;" disabled="" selected="" value="">By Date</option>
																			
																				<option value="today">Today			</option>
																				<option value="yesterday">Yesterday		</option>
																				<option value="custom">Custom Range   </option>
																					
																			</select>
																			<label class="form-label" for="firstName"><i class="icofont icofont-calendar"> </i>Date</label>
																		</div>
																		<div class="input-group mt-3 custom_date_range" hidden="">
																			<label class="input-group w-25">From</label>
																				<input type="date" id="fr_date_voted_or_report" class="w-100 form-control">
																		</div>
																		<div class="input-group mt-3 custom_date_range" hidden="">
																			<label class="input-group w-25">To</label>
																				<input type="date" id="to_date_voted_or_report" class="w-100 form-control">
																		</div>
																</div>
																<div class="col-lg-4">
																		<div class="form-outline">
																			<input type="text" placeholder="Type File Name Here" name="searchName" class="form-control">
																			<label class="form-label" for="firstName"><i class="icofont icofont-cubes"> </i>File Name</label>
																		</div>
																</div>
																
																
																
														</div>
														<div class="p-3 row d-flex flex-row-reverse ">
															<div class="col-lg-3">
																<div class="form-group mb-0">
																			<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" >
																							Filter
																							in Drive</button>
																</div>
																
															</div>
															<div class="col-lg-3">
																<div class="form-group mb-0">
																	<button type="button" class="w-100 btn btn-danger btn-filter-voted-or-reset"><i class="icofont icofont-history"></i>  RESET FILTER</button>
																</div>
															</div>
														</div>
													</fieldset>
													<!--	<div class="col-sm-3">
													
															<span class="search-icon"><i class="ti-search" aria-hidden="true"></i></span>
												
														</div>	-->
													</div>
												</div>
										</form>
											<!--<button type="button" name="download_btn2" class="download_btn btn btn-grd-success w-25" >
																						chh</button>-->
												<button type="button" name="download_btn" class="download_btn btn btn-grd-success w-25" >
																						Download All Checked</button>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<table class="table" id="example" style="width:100%;">
														<thead>
															<tr>
																	<th style="width:20%;color:red;">SELECT</th>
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
																</tr>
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
								
								
								
								

								
								
	

					
					<!-- Modal -->

								<?php 	if (isset($_SESSION['admin']) || (isset($_SESSION['user_type']) && in_array($_SESSION['cfsv2_id'], $HO_account))) {?>
								<?php 		include 'gdrive_createfolder.php'; 
											include 'admin_modal.php'; 	
								}?>
	  
								<?php include 'gdrive_modal.php';?>
								<?php include 'memo_login_modal.php';?>
				   <!-- Modal end -->						
								<?php include 'swindlers.php'; ?>
										
									<?php if(!isset($_GET['mydrive']) && isset($_GET['shared'])) {?>	
											<div class="row">
												<div class="col-lg-5">
													<div class="page-header card">
														<div class="row align-items-end">
															<div class="col-lg-12">
																<div class="page-header-title">
																	<i class="icofont icofont-share bg-c-orenge"></i>
																	<div class="d-inline">
																		<h4><?php 
																		@$folder_shared_by = $_GET['gdrive_email'];
																		if(isset($_GET["email"])) {
																			$folder_shared_by = $_GET['email'];
																			
																		}
																		
																			echo "Shared by ". $_GET['full_name'] . "</br>";
																			
																				if (isset($_GET['customfname'])) { 
																					echo "	<span class='p-3' style='background-color:LightCoral; color:white; font-size:18px'><strong>*Folder Name* : ". utf8_encode($_GET['customfname'])."</strong></span> </br>";
																				 }
																				 ?>
																				
																		</h4>
																		<span style="font-size:10px;">*Note: Does not decrease your drive storage</span>
																	</div>
																</div>
															</div>
															
															
														</div>
													</div>
												</div>
												<div class="col-lg-7">
													<div class="page-header card">
														<div class="row align-items-end">
															<div class="col-lg-12">
																
																		<div class="table-responsive">
																			<table class='table' id="current_active_storage_shared" style='width:100%'>
																				<thead>
																					<tr>
																						<th style='text-align:center; width:1%; background-color:orange; color:white'>#</th>
																						<th style='text-align:center;'>Current </br> Viewing</th>
																						<th style='text-align:center;'>Drive </br> Storage</th>
																						<th style='text-align:center;'>New </br> Storage</th>
																					
																					</tr>											
																				</thead>			
																			</table>
																		</div>
																
																
															
															</div>
															
															
														</div>
													</div>
												</div>
											</div>
									
										<?php if(!isset($_GET['id'])) {?>	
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

										<?php if(isset($_GET['id'])) {?>		
																			<?php include "get_shared_folder.php";?>
														
												
										<?php }?>
									<?php }?>	

				<!-- Page-body end -->
                            </div>
                        </div>
      
						
							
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
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript" src="assets/js/datatables/jquery.dataTables.min.js"></script>

<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

<script>
	function DataTableReload(id) {
		$(id).DataTable().ajax.reload(null,false);
	}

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
 
 /* load_unseen_notification(); */
 
 
 $(document).on('click', '.dropdown-toggle', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });
 
/*  setInterval(function(){ 
  load_unseen_notification(); 
 }, 5000); */
 
});
</script>

<script>
$(document).on('change', '.filtero', function(e) { 
	var val_ = $(this).val();
	var customrange_select = $(".custom_date_range");
		if(val_ == "custom"){
				
				customrange_select.removeAttr('hidden');
		}
		else {
			
				customrange_select.attr("hidden",true);
		}

});	

$(document).on('change', '#fr_date_voted_or_report', function(e) { 
	var val_ = $(this).val();
	/* alert(val_); */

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
			// swal({ message: "Creating folder....", text: "Creating Folder....", icon: 'assets/images/loading.gif'});
			loading();
		  },
		 success:function(data){
		   console.log(data);
		   //Success Message == 'Title', 'Message body', Last one leave as it is
			// swal("Success!", "Folder Successfully Created! Refreshing page...", "success"); 
			success("Folder Successfully Created! Refreshing page...");
			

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
  
  
  var userid = "";
  <?php if(isset($_GET["user_id"])) { ?>
	var userid = "<?php echo $_GET['user_id']?>";
  <?php }?>
  
  
  $('#drive_info_table').dataTable({
		"bPaginate": true,
		scrollY:        "400px",
		scrollX:        true,	
		scrollCollapse: true,
		"destroy": true,

			 rowReorder: {
						selector: 'td:nth-child(0)'
					},

		responsive: true,
		"destroy": true,

		ajax: {
			url: "json_get_data.php?drive_info_table&&userid="+userid,
			'dataSrc': ""
		},
		"columns": [
	
			{ "data": "num" },
			{ "data": "action" },
			{ "data": "driveid" },
			{ "data": "gdriveapijson" },
			{ "data": "gdriveapiemail" },
			{ "data": "gdrivemainemail" },
			{ "data": "action" }
		
		]
		//,
		//'columnDefs': [ {
		//			'targets': [0], // column index (start from 0)
		//			'orderable': false, // set orderable false for selected columns
		//		 }]
	});
	
	 var uid = "";
	  <?php if(isset($_GET["uid"])) { ?>
		var uid = "<?php echo $_GET['uid']?>";
	  <?php }?>
	  
	  var gdrive_email = "";
	  <?php if(isset($_GET["gdrive_email"])) { ?>
		var gdrive_email = "<?php echo $_GET['gdrive_email']?>";
	  <?php }?> 
	  
	  <?php if(isset($_GET["email"])) { ?>
		var gdrive_email = "<?php echo $_GET['email']?>";
	  <?php }?> 

	  var user_drive_id = "";

	  <?php if(isset($_GET["drive_id"])) { ?>
		var user_drive_id = "<?php echo $_GET['drive_id']?>";
	  <?php }?> 



	  
	 $('#current_active_storage_shared').dataTable({
		"bPaginate": true,
		scrollY:        "100px",
		scrollX:        true,	
		scrollCollapse: true,
		"destroy": true,

			 rowReorder: {
						selector: 'td:nth-child(0)'
					},

		responsive: true,
		"destroy": true,

		ajax: {
			url: "json_get_data.php?current_active_storage_shared&&userid="+uid+"&&gdrive_email="+gdrive_email+"&&drive_id="+user_drive_id,
			'dataSrc': ""
		},
		"columns": [
	
			{ "data": "num" },
			{ "data": "action" },
			{ "data": "driveid" },
			{ "data" : "new_storage"}
		
		]
		//,
		//'columnDefs': [ {
		//			'targets': [0], // column index (start from 0)
		//			'orderable': false, // set orderable false for selected columns
		//		 }]
	});
	
	$(document).on('submit', '#add-storage-form', function(e) {
			e.preventDefault();
			var id = $(this).data("id");
			var formData = new FormData(this);
			
			
		  $.ajax({
			  url: "submit_add_storage.php?id="+id,
				data:formData,
					processData: false,
					contentType: false,			  //===PHP file name====
			  type:'POST',
			  beforeSend: function() {
				//Success Message == 'Title', 'Message body', Last one leave as it is
					// swal({ message: "Inserting....", text: "Adding Storage...", icon: 'admin/assets/images/loading.gif'});

					loading();
			  },
			   success:function(data){
			     console.log(data);
			     //Success Message == 'Title', 'Message body', Last one leave as it is
					swal.close();
						if(data == 2) {
							
							// swal("Success!", "Drive Successfully Inserted!", "success");
							
							success("Drive Successfully Inserted!");
							DataTableReload("#drive_info_table")
					}
				
			    
			   }, 
			  error:function(data){
				//Error Message == 'Title', 'Message body', Last one leave as it is
				// swal("Oops...", "Something went wrong :(", "error");

				error();
			  }
			});
	
	});
  
	$(document).on('change', '.search_brand_admin_storage', function(e) {
		
		e.preventDefault();
		var userio = $(this).val();	
		window.location.href = "rmsystems.php?admin_storagelist&&user_id="+userio;
		
	});
	
	$(document).on('click', '.current_active_storage_shared_btn', function(e) {
		
		e.preventDefault();
		var userid = $(this).data("id");
		var driveid = $(this).data("driveid");
		var branch_user = $(this).data("branch");
		var driveinfo_num = $(this).data("driveinfo_num");	
		var gdriveemail = $(this).data("gdriveemail");
		var full_name = $(this).data('full_name');	
		var new_storage = $(this).data("new_storage");
		var user_drive_id = $(this).data("user_drive_id");

		window.location.href = "rmsystems.php?shared&&uid="+userid+"&&gdrive_email="+gdriveemail+"&&drive_id="+user_drive_id+"&&full_name="+full_name+"&&new_storage="+new_storage;
		// swal({ message: "Changing....", text: "Changing Drive....", icon: 'assets/images/loading.gif'});

		loading();
		
	});
	
  
  $(document).on('change', '.driveinfo_default_btn', function(e) {
			e.preventDefault();

			var userid = $(this).data("id");
			var driveid = $(this).data("driveid");
			var branch_user = $(this).data("branch");
			var driveinfo_num = $(this).data("driveinfo_num");
			
			if ($(this).is(':checked')) {
				var check = "1";
			} else {
				var check = "0";
			}
			
			/* alert(check); */
			
				$.ajax({
					  url:'submit_driveinfo_default.php',
					  data:{
							check: check,
							userid: userid,
							driveid: driveid,
							driveinfo_num: driveinfo_num,
							branch_user: branch_user,
						},
					  type:'POST',
					  beforeSend: function() { 
						
						// swal({ message: "Changing....", text: "Changing Default....", icon: 'assets/images/loading.gif'});

						loading();
					  },
					 success:function(data){
					   console.log(data);
					   
								if(data == 2) {
									// swal("Success!", "Default storage changed for this account!", "success");

									success("Default storage changed for this account!");
									DataTableReload("#drive_info_table");
								}
								else {
									// swal("Success!", data, "success");
									success(data);
								}
					 },
					  error:function(data){
						
						// swal("Oops...", "Something went wrong :(", "error");

						error();
					  }
					});
		});
  
});
</script>



</body>

</html>
