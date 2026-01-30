<!-- Create Folders in Google Drive-->


<?php 				
error_reporting(E_ALL);
ini_set('display_errors', true);
		include 'conndb.php';
										
			require __DIR__ . '/gdrive/vendor/autoload.php';

			$client = new Google_Client();
			$client->setApplicationName('Google Drive API PHP Quickstart');
			$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
			//('gdrive/json/'.$_SESSION['json'] .'.json');
			$client->setScopes(Google_Service_Drive::DRIVE);
			$client->setAccessType('offline');

			// New adjustment commonwealth testing
			if($_SESSION['new_storage'] == '1'){
				$client->setSubject('ef-cfsv2@efcfsv2.net');
			}else{
				$client->setSubject($_SESSION['json_email']);
			}
										
					$service = new Google_Service_Drive($GLOBALS['client']);
					//change  CFS folder here if exist
					$parameters['pageSize'] = 1000; 
					$parameters['q'] = "mimeType='application/vnd.google-apps.folder' and trashed=false and name='{$_SESSION['full_name']}'"; 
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
									<input type="text" class="form-control" name="foldername" onkeypress="return /^[a-zA-Z_@/()'-= ]+$/i.test(event.key)" tabindex="1" placeholder="Create Folder Name"> 
									<select name="existFolder" id="existFolder" readonly>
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
														
												<?php } 
											}	catch (\Throwable $th) { }  ?>
									</select></br></br>
								<button type="submit" name="createFolderButton" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
															Create Folder</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	<!-- End  Create Folder -->
	
<!--<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>-->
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
		// swal("Success!", "Folder Successfully Created!", "success");

		success("Folder Successfully Created!");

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

