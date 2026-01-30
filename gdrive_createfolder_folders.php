<!-- Create Folders in Google Drive-->


<?php 				
error_reporting(E_ALL);
ini_set('display_errors', true);
		include 'conndb.php';
		date_default_timezone_set('Asia/Manila');									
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
					//change  CFS folder here if exist
					$parameters['pageSize'] = 1000; 
					$parameters['q'] = "mimeType='application/vnd.google-apps.folder' and 'root' in parents and trashed=false"; 
					//------
					@$files = $service->files->listFiles($parameters);


?>
<!-- Create Folder Start -->
		<div class="modal fade" id="gdriveCF" role="dialog" aria-labelledby="gdriveCFLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h2 id="gdriveCFLabel">Create Folder </br> </h5><br/>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
						<div class="modal-body">
							<form role="form" id="createfolder-form" method="post">
									<input type="text" class="form-control" name="foldername" tabindex="1" onkeypress="return /[0-9a-zA-Z]/i.test(event.key)" placeholder="Create Folder Name"> 
									<select name="existFolder" id="existFolder" hidden readonly>
										<option value=''>New Root Folder </option>
										<?php 	foreach( $files as $k => $file ){ 
														?>
											<!-- <option value="<?php //echo $file['id'];?>"> <?php //echo $file['name']; ?> </option> <?php } ?> -->
												<?php try {
														// subfolder
														$listsubfolders['q'] = "mimeType='application/vnd.google-apps.folder' and '{$file['id']}' in parents";
														@$sub_files = $service->files->listFiles($listsubfolders);
														//array('q' => "'{$file['id']}' in parents"));
														
														foreach( $files as $kk => $sub_file ) {						  
														?>
												<option value="<?php echo $sub_file['id'];?>" <?php if (preg_match('/CFSv2/',$sub_file['name'])) {echo 'selected';} ?> > <?php echo $sub_file['name'];?></option>
											<?php 	//try {
													//	// subfolder_2
													//	$listsubfolders2['q'] = "mimeType='application/vnd.google-apps.folder' and '{$sub_file['id']}' in parents";
													//	@$sub_files2 = $service->files->listFiles($listsubfolders2);
													//	//array('q' => "'{$file['id']}' in parents"));
													//	
													//	foreach( $sub_files2 as $kk => $sub_file_2 ) {						  
														?>
												<!--<option value="<?php //echo $sub_file_2['id'];?>"> <?php //echo $sub_file_2['name'];?></option>
													<?php //try {
														// subfolder_3
															//$listsubfolders3['q'] = "mimeType='application/vnd.google-apps.folder' and '{$sub_file_2['id']}' in parents";
															//@$sub_files2 = $service->files->listFiles($listsubfolders3);
															////array('q' => "'{$file['id']}' in parents"));
															//
															//foreach( $sub_files2 as $kk => $sub_file_3 ) {						  
															?>
												<option value="<?php //echo $sub_file_3['id'];?>"> <?php //echo $sub_file_3['name'];?></option> -->
												
														<?php //} }	catch (\Throwable $th) { }  ?>
														
													<?php //} }	catch (\Throwable $th) { }  ?>
														
												<?php } }	catch (\Throwable $th) { }  ?>
									</select></br></br>
								<button type="submit" name="createFolderButton" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
															Create Folder</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	<!-- End  Create Folder -->
	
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

  $('#createfolder-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/createfolder.php', //===PHP file name====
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
	    //  swal("Success!", "Folder Successfully Created!", "success");

		success("Folder Successfully Created!");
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

