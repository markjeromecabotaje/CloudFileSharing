<?php
			
		include 'conndb.php';
		date_default_timezone_set('Asia/Manila');	
			
?>

		<div class="modal fade" id="gdriveModal" tabindex="" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h2 id="exampleModalLabel">Upload to My Drive </br> </h5><br/>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
					<div class="modal-body">
	<!-- modal body starts here -->
					<div class="col-sm-12">
						<h5 class='p-3 rounded' style='background-color:red; color:white;'><strong>*Files selected will directly upload to:</strong></h5>
					</div>
					<h5 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>My Drive</strong></h5>
						
					<form action="gdrive/classes/upload.php" method="post" enctype="multipart/form-data" onSubmit="return validate();" class="md-float-material upload_form">
						<div class="input-group">
							<span class="md-line">Select which branch/dept to share your file: &nbsp </span> 
								<select name="existFolder" class="form-control" id="rootfolder_list">
									<option value=''>Please choose a branch/dept </option>
								
								</select>
						</div>
						
						<div class="input-group">
							<span class="md-line">Choose Files (max.50mb): &nbsp </span>
							<input type="file" name="file[]" id="file" class="file form-control" onchange="javascript:updateList()" multiple>
						</div>
						
						<div class="input-group">
							<div id="fileList"></div>
						</div> 	
						
							<input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>
							<input type="text" name="custom_fname" value=" " hidden readonly>	
							<input type="text" name="root_fname" value=" " hidden readonly>	
													
						<div class="input-group">	
						<?php 	$log_userid = $_SESSION['cfsv2_id']; 
								$db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
							<input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
						</div>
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
						<!-- <div class="modal-footer">
						<!-- 	<button type="button" style="background-color:blue;"class="btn btn-secondary"> <!--data-dismiss="modal"  Add </button> -->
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
						 
<script src="https://cdn.bootcss.com/jquery/3.3.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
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
     if (imageSize > 52428800){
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
    var input = document.getElementById('file');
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
$('input#file_2').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_2');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_2');
	
  for (var i = 0; i < imageArr.files.length; i++){
     var imageSize = imageArr.files[i].size;
     var imageName = imageArr.files[i].name;
     if (imageSize > 52428800){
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
	return true;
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
$('input#file_3').change(function(){
  var imageSizeArr = 0;
  var imageArr = document.getElementById('file_3');
  var imageCount = imageArr.files.length;
  var imageToBig = false;
  var output = document.getElementById('fileList_3');
	
  for (var i = 0; i < imageArr.files.length; i++){
     var imageSize = imageArr.files[i].size;
     var imageName = imageArr.files[i].name;
     if (imageSize > 52428800){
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

<!-- END Get Root Folders -->



