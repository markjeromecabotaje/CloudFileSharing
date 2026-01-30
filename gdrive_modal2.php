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
					</div></br></br>
					
					 </form>
					
<!-- end modal body -->
							
						</div>
						
					
						<!-- <div class="modal-footer">
						<!-- 		
						<!-- 
						<!-- </div> -->
						</div>
					</div>
				</div>
			</div>
					
					<!-- <div class="input-group">											-->		
						<!-- 	<span class="md-line">Select Branch; &nbsp</span>               -->                              
						<!-- 		<select name="branchid" id="branchid">                      -->
						<!-- 			<option value="volvo">Please Select Branch</option>     -->
						<!-- 			<option value="saab">Alabang</option>                   -->
						<!-- 			<option value="mercedes">Anitpolo</option>              -->
						<!-- 			<option value="audi">Mandaluyong</option>               -->
						<!-- 		</select>                                                   -->
						<!-- 					<!-- <input type="text" class="form-control" name="usercode" placeholder="Assign Password" >     -->            
						<!-- </div> 
						<div class="input-group">
						 	<span class="md-line">Select Department; &nbsp</span>                                             
						 		<select name="branchid" id="branchid"> 
									<option value="volvo">Please Select Department</option>
									<option value="volvo">Department</option>
									<option value="saab">Accounting</option>											
									<option value="mercedes">HR</option>
									<option value="audi">Operating</option>
								</select>
											<!-- <input type="text" class="form-control" name="usercode" placeholder="Assign Password" >               
						 </div> -->  
						 
<!--<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- restrict file type <script>
<!-- $("#upload_form").bind("submit", function() {
<!-- var ext = $('#file').val().split('.').pop().toLowerCase();
<!-- if($.inArray(ext, ['gif','png','jpg','jpeg']) == -1) {
<!--     alert('invalid extension!');
<!-- 	return false;
<!-- }
<!-- });
<!-- </script> -->

<!-- <script type="text/javascript">

$(document).ready(function(){

  $('#createfolder-form').on('submit',function(e) {  //Don't foget to change the id form
  
  $.ajax({
      url:'gdrive/classes/createfolder.php', //===PHP file name====
      data:$(this).serialize(),
      type:'POST',
	  beforeSend: function() {
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal({ message: "Loading...", text: "Loadingsss....", icon: 'assets/images/loading.gif'});
	  },
      success:function(data){
        console.log(data);
        //Success Message == 'Title', 'Message body', Last one leave as it is
	    swal("Success!", "Message sent!", "success");
      },
      error:function(data){
        //Error Message == 'Title', 'Message body', Last one leave as it is
	    swal("Oops...", "Something went wrong :(", "error");
      }
    });
    e.preventDefault(); //This is to Avoid Page Refresh and Fire the Event "Click"
  });
});
</script> -->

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
	
 // for (var i = 0; i < imageArr.files.length; i++){
 //    var imageSize = imageArr.files[i].size;
 //    var imageName = imageArr.files[i].name;
 //    if (imageSize > 52428800){
 //        var imageSizeArr = 1;
 //    }
 //    if (imageSizeArr == 1){
 //        alert(imageName+': file too big\n');
 //        imageToBig = true;
 //    }
 //    else if (imageSizeArr == 0){
 //        console.log(imageName+': file ok\n');
 //    }
 // }
 
   var totalSize = 0;

  $("#select_file").each(function() {
    for (var i = 0; i < this.files.length; i++) {
      totalSize += this.files[i].size;
    }
  });

  var valid = totalSize <= 52428800;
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
	//if (parseInt(imageArr.files.length)>6){
    //     alert("You can only upload a maximum of 6 files");
	//		document.getElementById('file_2').value = "";
	//		output.innerHTML = "<span class='text-danger'>*You can only select up to 6 Files</span>"
    //    }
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

<!-- Javascript for Upload in Custom Folders -->
 <script>
$('#file_2').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_2');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_2');
	
 // for (var i = 0; i < imageArr.files.length; i++){
 //    var imageSize = imageArr.files[i].size;
 //    var imageName = imageArr.files[i].name;
 //    if (imageSize > 52428800){
 //        var imageSizeArr = 1;
 //    }
 //    if (imageSizeArr == 1){
 //        alert(imageName+': file too big\n');
 //        imageToBig = true;
 //    }
 //    else if (imageSizeArr == 0){
 //        console.log(imageName+': file ok\n');
 //    }
 // }
 
   var totalSize = 0;

  $("#file_2").each(function() {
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
	//if (parseInt(imageArr.files.length)>6){
    //     alert("You can only upload a maximum of 6 files");
	//		document.getElementById('file_2').value = "";
	//		output.innerHTML = "<span class='text-danger'>*You can only select up to 6 Files</span>"
    //    }
});  
</script>

 <script>
function validate_2() {
	var branchid = $("#existFolder_2");
	var file = $("#file_2");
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
	return setTimeout(function(){
		location.reload();
	}, 2000);
}
</script>

<script>
function updateList_2() {
    var input = document.getElementById('file_2');
    var output = document.getElementById('fileList_2');
    var children = "";
    for (var i = 0; i < input.files.length; ++i) {
        children += '<li class="list-group-item d-block justify-content-between align-items-center">' + input.files.item(i).name + '&nbsp&nbsp&nbsp<h5 class="d-inline"><span class="badge badge-primary">' + formatBytes(input.files.item(i).size) + '</span></h5></li>';
    }
    output.innerHTML = '<h5><ul class="md-line text-success list-group" >Selected Files: </ul></h5>'+children;
}

</script>

<!-- END Javascript for Upload in Custom Folders -->


<!-- Javascript for Update in folders per date -->
 <script>
$('#file_3').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_3');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_3');
	
 // for (var i = 0; i < imageArr.files.length; i++){
 //    var imageSize = imageArr.files[i].size;
 //    var imageName = imageArr.files[i].name;
 //    if (imageSize > 52428800){
 //        var imageSizeArr = 1;
 //    }
 //    if (imageSizeArr == 1){
 //        alert(imageName+': file too big\n');
 //        imageToBig = true;
 //    }
 //    else if (imageSizeArr == 0){
 //        console.log(imageName+': file ok\n');
 //    }
 // }
 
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
	alert('Max File Size is 50mb');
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
								
								// const successr = document.createElement('div')
								// successr.innerHTML = '	Uploading Status: </br></br> <div class="progress" id="progress_bar" style="height:20px;"><div class="progress-bar" role="progressbar" id="progress_bar_process" style="width: 1%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div></div></br>';
			
								// swal({ 	
								// 	buttons: false,
								// 	closeOnClickOutside: false,
								// 	message: "Inserting to database...", 
								// 	content: successr, 
								// 	icon: 'assets/images/loading.gif'
									
								// });
									
								// 	xhr.upload.onprogress = function (event) {
										
								// 				/* swal({ message: "File uploading....", text: "File uploading....", icon: 'assets/images/loading.gif'}); */
												
												
								// 				var percent_completed = Math.round((event.loaded / event.total) * 100);
								// 				/* var percent_completed = Math.round((event.loaded / event.total) * 100); */

								// 				_('progress_bar_process').style.width = percent_completed + '%';

								// 				_('progress_bar_process').innerHTML = percent_completed + '% completed';
										

								// 	};
									
								$('#gdriveModal').modal('hide');
								loading();
							
								return xhr;
								
								//var loading = 'Uploading Files: </br><div id="text_up_status"></div><div class="progress" id="progress_bar" style="height:20px;"><div class="progress-bar" role="progressbar" id="progress_bar_process" style="width: 1%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div></div></br>';
								//var text_upstatus = '<button class="btn btn-primary" type="button" disabled=""><i class="ti-reload"></i>&nbsp Saving... Please wait...</button></br>'	
								//
								//$('#loading_upload').html(loading);
								//
								//$('#text_up_status').html(text_upstatus);
								//
								//_('progress_bar').style.display = 'block';
								//
								//var xhr = $.ajaxSettings.xhr();
								//
								//	xhr.upload.onprogress = function (event) {
								//	
								//			var percent_completed = Math.round((event.loaded / event.total) * 100);
								//
								//			_('progress_bar_process').style.width = percent_completed + '%';
								//
								//			_('progress_bar_process').innerHTML = percent_completed + '% completed';
								//	};
								//return xhr;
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
								
						}).fail(function (e) {
							// swal("Oops...", "Something went wrong :( Please contact your administrator", "error");

							error();
						});
						 

			/* 	} 
				else {

				}
			}); */
				e.preventDefault();
		  });  
	 });  
 
 }
 
 onSubmitUploadForm("#gdrive-upload-form");
 onSubmitUploadForm("#gdrive-upload-inFolder-form","d");

	 
	 


</script>
<!-- END Get Root Folders -->



