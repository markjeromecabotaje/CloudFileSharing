<?php
			
		include 'conndb.php';
		date_default_timezone_set('Asia/Manila');	
			
?>

<div class="modal fade" id="gdriveModal" tabindex="" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h2 id="exampleModalLabel">Upload to Google Drive </br> </h5><br/>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
			</button>
		</div>
			<div class="modal-body">
			<!-- modal body starts here -->
			<div class="col-sm-12">
				<h5 class='p-3 rounded' style='background-color:red; color:white;'><strong>*Files selected will directly upload to:</strong></h5>
			</div>
			<h5 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>My Google Drive</strong></h5>
			
				<form role="form" name="gdrive-upload-form" id="gdrive-upload-form" method="post" enctype="multipart/form-data" onSubmit="return validate();" class="md-float-material">  
	
				<div class="input-group">
					<span class="md-line">Select which branch to share your file: &nbsp </span> 
						<select name="existFolder" class="form-control" id="rootfolder_list">
							<option value='1'>Please choose a branch </option>
						</select>
				</div>
				
				<div class="input-group">
					<span class="md-line">Choose Files (max.70mb): &nbsp </span>
					<input type="file" name="file[]" id="select_file" class="file form-control filetoupload" onchange="javascript:updateList()" multiple>
				</div>
				
				<div class="input-group">
					<div id="fileList"></div>
				</div> 
				
				<div id="uploaded_image" class="row"></div>
			
				<div id="loading_upload"></div>
					<input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>
					<input type="text" name="custom_fname" value=" " hidden readonly>	
					<input type="text" name="root_fname" value=" " hidden readonly>				
				
				<?php 	$log_userid = $_SESSION['cfsv2_id']; 
						$db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
					<input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
				
				<div class="row">                                                                          
					<div class="col-md-12">																		    
							<button type="submit" id="upload_button2" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
											Upload</button>
					</div>
					</br>
					</br>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
					

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>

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
$('#select_file').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('select_file');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList');
  var totalSize = 0;

  $("#select_file").each(function() {
    for (var i = 0; i < this.files.length; i++) {
      totalSize += this.files[i].size;
    }
  });

  var valid = totalSize <= 83886080;
  if (!valid) {
    
	imageToBig = true;
	/* alert('Over Max Size'); */
  }
  
  
  
  if(imageToBig){
    //give an alert that at least one image is to big
	alert('Max File Size is 70mb');
	document.getElementById('file_2').value = "";
	output.innerHTML = "<span class='text-danger'>Please choose again.</span>"
  }
});  
</script>


<script>
function validate() {
	var branchid = $("#rootfolder_list");
	var file = $("#file");
	if(branchid.val() == '')
    {
        alert('Please select a branch');
		branchid.addClass("form-control-danger");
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
    var input = document.getElementById('select_file');
    var output = document.getElementById('fileList');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>




<!-- Javascript for Update in folders per date -->
 <script>
$('#file_3').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_3');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_3');
  var totalSize = 0;

  $("#file_3").each(function() {
    for (var i = 0; i < this.files.length; i++) {
      totalSize += this.files[i].size;
    }
  });

//   For 50 mb validation
//   var valid = totalSize <= 52428800;
var valid = totalSize <= 83886080; // 70 MB

  if (!valid) {
    
	imageToBig = true;
	/* alert('Over Max Size'); */
  }

  if(imageToBig){
    //give an alert that at least one image is to big
	alert('Max File Size is 70mb');
	document.getElementById('file_3').value = "";
	output.innerHTML = "<span class='text-danger'>Please choose again.</span>"
    }
  if (parseInt(imageArr.files.length)>6){
         alert("You can only upload a maximum of 6 files");
			document.getElementById('file_3').value = "";
			output.innerHTML = "<span class='text-danger'>*You can only select up to 6 Files</span>"
  }
});  
</script>

<script>
function validate_3() {
	var datelist = $("#datelist");
	var file = $("#file_3");
	if(branchid.val() == '')
    {
        alert('Please select a branch');
        return false;
    }
	if(file.val() == '')
    {
        alert('Please choose files to upload.');
        return false;
    }
	if(datelist.val() == '')
    {
        alert('Please select a date folder');
        return false;
    }
	return true;
}
</script>

<script>
function updateList_3() {
    var input = document.getElementById('file_3');
    var output = document.getElementById('fileList_3');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>
<!-- END Javascript for Update in folders per date -->

<!-- Get Root Folders via Ajax-->
<script>
$(document).ready(function(){
	$("#upload_share").on('click', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
		event.preventDefault();
		var id = this.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
		
		$.ajax({
			url:'select_root.php',
			method:'POST',
			dataType: "json",
			success: function(r) {
				var data = r.rootfolder_listed;
				var options = '';

				for(var i=0; i<data.length; i++) { // Loop through the data & construct the options
					if ($("#rootfolder_list option[value='"+data[i].id+"']").length > 0)
					{
						options += '';
					}
					else {
						
						options += '<option value="'+data[i].id+'">'+data[i].name+'</option>';
					}
				}
				
				// Append to the html
				$('#rootfolder_list').append(options);
				
			}
		}); 
	});
	
});
</script>

<script>
function _(element)
{
    return document.getElementById(element);
}

 function onSubmitUploadForm(id,modal = "main",assignedURL = "gdrive/classes/upload.php") {
	$(document).ready(function(){  
 

	  $(id).on('submit',function(e) { 
		if(modal == "main") {
		 var branchid = $("#rootfolder_list");
			var file = $(".filetoupload");
			if(branchid.val() == '1')
			{
				alert('Please select a branch');
				 branchid.addClass("form-control-danger");
				return false;
			}
			else {
				 branchid.removeClass("form-control-danger");
				 branchid.addClass("form-control-success");
			}
			if(file.val() == '')
			{
				alert('Please choose files to upload.');
				 file.addClass("form-control-danger");
				return false;
			}
			else {
				 file.removeClass("form-control-danger");
				 file.addClass("form-control-success");
			}
		}
			 /* swal({
				title: "Are you sure you want to save this record?",
				icon: "warning",
				buttons: true,
				dangerMode: true,
			})
			.then((willCancel) => {
				if (willCancel) { */
					$.ajax({
							url: assignedURL, //===PHP file name====
							data:new FormData(this),
							processData: false,
							contentType: false,
							type:'POST',
							xhr: function () {
								var xhr = $.ajaxSettings.xhr();
								
								$('#gdriveModal').modal('hide');
								loading();
								return xhr;
								
							}
					}).done(function (data) {
								console.log(data);
								// swal("Success!", data, "success");

								success(data);
								$('#gdrive-upload-form')[0].reset();

								document.getElementById('file_2').value = "";
								document.getElementById('file_3').value = "";
								//$("#example").DataTable().ajax.reload(null,false);
								var text_done_status = '<a href="#" class="btn btn-success rounded-pill"><i class="ti-check"></i>Saved!</a>';
								$('#text_up_status').html(text_done_status);


								setTimeout(function(){
									// reload the current page
									location.reload();
								},5000);
								
					}).fail(function (xhr, status, err) {
							console.log("Error Status:", status);
							console.log("Error Thrown:", err);
							console.log("Response Text:", xhr.responseText);
							error();
					});
						 

			/* 	} 
				else {

				}
			}); */
				
		  });  
	 });  
 
 }
 
 onSubmitUploadForm("#gdrive-upload-form");


</script>
<!-- END Get Root Folders -->



