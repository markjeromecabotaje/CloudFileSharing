<div class="row">
    <div class="col-lg-6">
        <div class="card">

            <input type="text" value="<?php echo $_GET['id']; ?>" id="get_id" name="get_id" hidden>
            <input type="text" value="<?php echo $_GET['foldername']; ?>" id="folder_name" name="folder_name" hidden>
            <input type="text" value="<?php echo $_GET['email']; ?>" id="email_folder" name="email_folder" hidden>
            <input type="text" value="<?php echo $_GET['customfname'] ?? null; ?>" id="folder_selected" name="folder_selected" hidden>

            <!-- Div For Creating Folder and Custom Upload -->
            <div class="row m-0 p-0">
                <!-- Creating Folder -->
                <div class="col-lg-6 m-0 p-0">
                    <form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
                        <span class="pcoded-micon"><b></b></span>
                            &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                            
                            <button type="submit" class="myBtn left-navi-modal2 btn btn-round btn-grd-warning form-control" name="g_createfolders" data-toggle='modal' data-target="#gdriveCF_pb"> 
                                <i class='icofont icofont-folder'></i>
                                    Create New Folder
                            </button>	
                    </form>	
                </div>

                <!-- Custom Upload -->
                <div class="col-lg-6 m-0 p-0">
                    <form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
                        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                        <button type="submit" class="myBtn left-navi-modal2 btn btn-round hor-grd btn-grd-info form-control" name="g_upload" data-toggle='modal' data-target="#gdriveModal_pb"> 
                            <i class='icofont icofont-upload'></i>
                                <?php if(isset($_GET['customfname'])) {?> Custom Upload/Update <?php } else {?>Update List<?php }?>
                        </button>
                    </form></br></br>
                </div>
            </div>

            <div class="card-block table-border-style p-3 mt-0 pt-0">
                <div class="table-responsive">
                    <table class="table" id="gdrive_owned_files">
                        <thead>
                            <tr>
                                    <th>Folder Name</th>
                                    <th>Check Files</th>
                            </tr>
                        </thead>
                        <tbody>	

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 ">
        <div class="card">
            <div class="card-block table-border-style p-3">
                <div class="table-responsive">
                    <table class="table" id="gdrive_owned_subfolder">
                        <thead>
                            <tr>
                                    <th>Sub-Folders : </th>

                            </tr>
                        </thead>
                        <tbody>	

                        </tbody>
                    </table>			
                </div>
            </div>
        </div>
    </div>
</div>


<?php include './include/script.php'; ?>

<!-- GET FILES Start Modal -->
	<!-- Modal File List -->
	<div id="file_list" class="modal fade" role="dialog">
		<div class="modal-dialog  modal-xl">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">								
						<button type='button' id="button_fname" class='btn btn-success'></button>				
				</div>
				<div class="modal-body">
					<h3 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>*You may only View & Download The Files</strong></h3></br></br>
						<div class="table-responsive">			
							<table class='table filelist' id='filelist' style='width:100%'>
								<thead>
									<tr>
										<th style='text-align:center; color:red;'>File Name</th>
										<th style='text-align:center;'>Time Uploaded</th>
										<th style='text-align:center;'>Size</th>
										<th style='text-align:center;'>Download</th>
										<th style='text-align:center;'>View</th>
										
									</tr>											
								</thead>			
							</table>
						</div>						
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
		
    <!-- Create Folder Modal -->	
    <div class="modal fade" id="gdriveCF_pb" role="dialog" aria-labelledby="gdriveCFLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h2 class='p-1 rounded d-block' style='background-color:SandyBrown; color:white;'><strong>Creating Custom Folder...</strong></h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <form role="form" id="createfolder-form-pb" method="post">
                                            <div class="form-group">
                                                <label for="name" class="cols-sm-2 control-label">Preferred Folder Name:</label>
                                                <div class="cols-sm-10">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-user fa" aria-hidden="true"></i></span>
                                                        <input type="text" class="form-control" name="foldername" tabindex="1" onkeypress="return /^[a-zA-Z_@/()'-= ]+$/i.test(event.key)" placeholder="Type Folder Name"> </br>
                                                    </div>
                                                </div>
                                            </div>
                                        <select name="existFolder2" id="existFolder2" class="form-control" hidden required>
                                            <?php $idFolder = $_GET['id']; $whereFolder = $_GET['foldername'];?>
                                            <option value='<?php echo $idFolder;?>'>*Create here - <?php echo folder_rename($whereFolder,"to"); ?></option>
                                        </select>
                                        <button type="submit" name="createFolderButton" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
                                                                Create Folder</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>		
                </div>
            </div>
        </div>
    </div>
    <!-- End Create Folder Modal -->




    <!-- Upload Custom Folders START-->
	<div class="modal fade" id="gdriveModal_pb" tabindex="" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
	<div class="modal-content">
		<div class="modal-header">
			<h2 id="exampleModalLabel">Custom Upload/Update </br> </h5><br/>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
			</button>
		</div>
	<div class="modal-body">
	<div class="row">
	<div class="col-sm-12">
	<div class="sub-title"> • Files • </div>
	<!-- Nav tabs -->
	<ul class="nav nav-tabs  tabs" role="tablist">
	<?php if(isset($_GET['customfname'])) {?>
		<li class="nav-item">
			<a class="nav-link active" data-toggle="tab" href="#home1" role="tab">Custom Upload</a>
		</li>
	<?php }?>
		<li class="nav-item">
			<a class="nav-link" data-toggle="tab" href="#home2" role="tab">Update List</a>
		</li>
	</ul>

	<!-- Upload in a Custom Folder-->
		<div class="tab-content tabs">
            <?php if(isset($_GET['customfname'])) {?>
                <div class="tab-pane active" id="home1" role="tabpanel">
                    <div class="col-sm-12">
                        <?php if(!isset($_GET['customfname'])) {?>
                            <h5 class='p-3 rounded' style='background-color:GoldenRod; color:white;'><strong>*Upload Files in Custom Folders:</strong></h5>
                        <?php  } else { 
                            $service = new Google_Service_Drive($GLOBALS['client']);
                            $folder_id2 = $_GET['id'];  	
                            @$results = $service->files->get($folder_id2);
                            $brName = $results->getname();?>
                            <h5 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>*Upload Files in <?php echo $brName;?></strong></h5>
                        <?php  } ?>

                    </div>

                    <form id="gdrive-upload-inFolder-form" method="post" enctype="multipart/form-data" class="md-float-material upload_form">
                        <?php if(!isset($_GET['customfname'])) {?>
                            <div class="input-group">
                                <span class="md-line">Please Select A Folder: &nbsp</span> 
                                <select name="existFolder" class="form-control">
                                    <option value=''>Please choose a folder </option>
                                        <?php 	$idFolder = $_GET['id']; $whereFolder = $_GET['foldername'];
                                                $listsubfolders['pageSize'] = 1000;
                                                $listsubfolders['q'] = "mimeType='application/vnd.google-apps.folder' and '$idFolder' in parents";	
                                                @$sub_folders = $service->files->listFiles($listsubfolders);
                                        ?>
                                        <?php 	foreach( $sub_folders as $k => $file ){ ?>
                                                    <?php if(!isset($_GET['customfname']) && strtotime($file['name']) == false) {?>
                                                    <option value="<?php echo $file['id'];?>" ><?php echo $file['name']; ?></option>	
                                                    <?php } else {}?>
                                        <?php }   ?>
                                    </option>
                                </select>
                            </div>
                        <?php }else {?>
                            <div class="input-group">
                                <select name="existFolder" class="form-control" readonly>
                                    <option value='<?php echo $_GET['id'];?>'><?php echo $_GET['customfname'];?> </option>
                                </select>
                            </div>
                        <?php }?>

                            <div class="input-group">
                                <span class="md-line">Choose Files (max.70mb): &nbsp </span>
                                <input type="file" name="file[]" id="file_2" class="file form-control" onchange="javascript:updateList_2()" multiple>
                            </div>
                            
                            <div class="input-group">
                                <div id="fileList_2"></div>
                            </div> 	
                            
                            <input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>
                            <input type="text" name="custom_fname" value="<?php if (isset($_GET['customfname'])) {echo $_GET['customfname']; } else { echo " ";}?>" hidden readonly>	
                            <input type="text" name="root_fname" value="<?php if (isset($_GET['foldername'])){echo $_GET['foldername']; } else { echo " ";}?>" hidden readonly>	

                            <div class="input-group">	
                                <?php 	$log_userid = $_SESSION['cfsv2_id']; 
                                        $db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
                                <input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
                            </div>
                            
                            <div class="row m-t-30">                                                                          
                                <div class="col-md-12">																		    
                                    <button type="button" name="custom_upload_btn" onClick="onUploadForm(`#gdrive-upload-inFolder-form`,`'d'`)" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">Uploads</button>
                                </div>
                            </div>
                    </form>				
                </div>	
            <?php } ?>


    <!-- Update Per Date File List-->
            <div class="tab-pane<?php if(!isset($_GET['customfname'])) {echo "active";}?>" id="home2" role="tabpanel">
                    <div class="card-header">
                        <h5 class='p-3 rounded' style='background-color:GoldenRod; color:white;'><strong>*Please Choose a file to update  list</strong></h5>						
                    </div>	
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <form action="gdrive/classes/update_list_date.php" method="post" enctype="multipart/form-data" onSubmit="return validate_3();" class="md-float-material upload_form">
                            
                                    <div class="form-group">
                                        <label for="name" class="cols-sm-2 control-label">Select a Date Folder: </label>
                                        <div class="cols-sm-10">
                                            <div class="form-group">
                                                <select name="existFolder" id="datelist" class="form-control" required="required">
                                                    <?php foreach( $files as $k => $file ){?>
                                                        <?php if(strtotime($file['name']) !== false) {?>
                                                    <option value='<?php echo $file['id'];?>'><?php echo $file['name'];?> </option>
                                                        <?php } else {}?>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="form-group">
                                            <span class="md-line">Choose Files (max.70mb): &nbsp </span>
                                            <input type="file" name="file[]" id="file_3" class="file form-control" onchange="javascript:updateList_3()" multiple>
                                        </div>
                                        <div class="form-group">
                                            <div id="fileList_3"></div>
                                        </div> 
                                        </div>
                                    <div class="form-group">
                                        <div class="fileList_3"></div>
                                    </div> 	
                                    
                                        <input type="text" name="foldername" value="<?php echo date('m/d/Y');?>" hidden readonly>	
                                        <input type="text" name="custom_fname" value="<?php if (isset($_GET['customfname'])) {echo $_GET['customfname']; } else { echo " ";}?>" hidden readonly>	
                                        <input type="text" name="root_fname" value="<?php if (isset($_GET['foldername'])){echo $_GET['foldername']; } else { echo " ";}?>" hidden readonly>	
                                        <input type="text" name="current_folder_id" value="<?php if (isset($_GET['id'])){echo $_GET['id']; } else { echo " ";}?>" hidden readonly>	
                                        
                                        
                                    <div class="form-group">	
                                        <?php 	$log_userid = $_SESSION['cfsv2_id']; 
                                            $db_brName = $myquery->query("SELECT * FROM `rm_system_users` WHERE `users_num` = '$log_userid'")->fetch_assoc(); ?>
                                        <input type="text" name="current_User" value="<?php echo $db_brName['user_code'];?>"  hidden readonly>	
                                    </div>	
                                    
                                    <div class="form-group ">
                                        <button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
                                                            Update</button>
                                    </div>
                                </form>																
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
    </div>


<!-- Data Table -->
<script>
    var getId = $('#get_id').val();
    var getFolderName = $('#folder_name').val();
    var getFolderEmail = $('#email_folder').val();

    console.log(getId);

    $(document).ready(function(){
        $("#gdrive_owned_files").dataTable({
            ajax : {
                type : 'GET',
                url : './gdrive_conn/mydrive_owned_folder.php',
                dataSrc : '',
                data : {
                    'get_id' : getId,
                    'folder_name' : getFolderName,
                    'folder_email' : getFolderEmail,
                }
            },
            ordering : false,
            destroy : true,
            columnDefs : [
                { "searchable": false, "targets": 1 }
            ],
            columns : [
                {'data' : function(row, type, set){
                    var display_folder = null;
                    var check_folder_time = row.check_folder_time;

                    display_folder = "<i class='ti-calendar'></i> " + row.file_name;
                    
                    return display_folder;
                }},
                {'data': function(row, type, set){
                    var display_permission = null;
                    var check_folder_time = row.check_folder_time;
                    var file_name = row.file_name;
                    var file_id = row.file_id;

                    display_permission = '<button type="button" class="checklist btn btn-success" style="font-size:12px;" data-toggle="modal" data-id="'+ file_id +'" data-filename="'+ file_name +'" data-target="#file_list">Check Files Inside</button>';
                    
                    return display_permission;
                }}
            ]
        });

        $("#gdrive_owned_subfolder").dataTable({
            ajax : {
                type : 'GET',
                url : './gdrive_conn/mydrive_owned_subfolder.php',
                dataSrc : '',
                data : {
                    'get_id' : getId,
                    'folder_name' : getFolderName,
                    'folder_email' : getFolderEmail,
                }
            },
            ordering : false,
            destroy : true,
            columnDefs : [
                { "searchable": false, "targets": 0 }
            ],
            columns : [
                {'data' : function(row, type, set){
                    var display_subfolder = null;

                    var check_folder_time = row.check_folder_time;
                    var file_name = row.file_name;
                    var file_id = row.file_id;
                    var owned_email = row.owned_email;

                    if(check_folder_time == false){
                        display_subfolder = '<a href="rmsystems.php?mydrive&&id='+ file_id +'&&foldername='+ getFolderName +'&&email='+ owned_email +'&&customfname='+ file_name +'"><i class="ti-folder"></i>  '+ file_name +'&nbsp&nbsp<span class="badge badge-danger"> Custom</span></a>';
                    }

                    return display_subfolder;
                }},
            ]
        });

        $("#gdrive_owned_files").on('click', '.checklist', function(e) { /* get the table id #swind_id_get and get the button class .getswind */
            e.preventDefault();
            var id2 = e.target.getAttribute('data-id'); /* declare unique html attribute like "data-id" and insert the data there so you can pass the data needed */
            var filename = e.target.getAttribute('data-filename');
            
            $('#button_fname').html(filename);
            
            $('.filelist').DataTable({
                destroy : true,
                "ajax": {
                    "url": "./gdrive_conn/mydrive_owned_files.php", /* get the json and not needing to insert <td> */
                    "type" : "POST",
                    "data": { 'folder_id': id2 },
                    "dataSrc": ""	 
                },
                "columns": [
                    { "data": function(row, type, set){
                        var display_filename = '<i class="ti-files"></i> ' + row.subfileName;
                        return display_filename;
                    }},
                    { "data": function(row, type, set){
                        var display_date_upload = row.date_upload;

                        return display_date_upload;
                    }},
                    { "data": function(row, type, set){
                        var display_file_size = row.size;

                        return display_file_size;
                    }},
                    { "data": function(row, type, set){
                        var display_download_link = row.download_link;

                        return '<a href="'+ display_download_link +'" target="_blank" class="badge badge-success"><h5><i class="ti-download"></i></h5></a>';
                    }},
                    { "data": function(row, type, set){
                        var display_view_link = row.view_link;

                        return '<a href="'+ display_view_link +'" target="_blank" class="badge badge-primary"><h5><i class="ti-eye justify-content-center"></i></h5></a>';
                    }}
                ],
                "order": [
                [ 1, 'desc' ]
                ],
                "columnDefs": [
                    {"className": "dt-center", "targets": 1},
                    {"className": "dt-center", "targets": 2},
                    {"className": "dt-center", "targets": 3},
                    {"className": "dt-center", "targets": 4},
                    { "type": "file-size", "targets": 2 },
                    { "type": "datetime-moment", "targets": 1 }
                ],			
            });
        });

        $.ajax({
            url : './gdrive_conn/mydrive_owned_update_list.php',
            type : 'GET',
            dataType: 'json',
            data : {
                'get_id' : getId,
            },
            success:function(response){
                console.log(response);
                
                $.each(response, function(keydata, value){
                    $('#datelist').append('<option value="'+value.file_id+'"> '+value.file_name +'</option>');
                });
                
            }
        });

    });

</script>

<!-- On Submitting of Files -->
<script>

function onUploadForm(id,modal = "main"){
    var branchid = $('#existFolder2').val();
    var file = $('#file_2').val();
    var formElement = $(id)[0];

    // ✅ Use the actual form element for FormData
    var formData = new FormData(formElement);

    // Validation for Branch and File Upload
    if(branchid == ''){
        alert('Please select a branch');
        return false;
    }

    if(file == ''){
        alert('Please choose files to upload.');
        return false;
    }

    // Adjusted folder
    if(modal == "main") {
        var rootfolder = $("#rootfolder_list");
        var uploadedfile = $(".filetoupload");

        if(rootfolder == '1')
        {
            alert('Please select a branch');
            rootfolder.addClass("form-control-danger");
            return false;
        }
        else {
            rootfolder.removeClass("form-control-danger");
            rootfolder.addClass("form-control-success");
        }
        if(uploadedfile == '')
        {
            alert('Please choose files to upload.');
            uploadedfile.addClass("form-control-danger");
            return false;
        }
        else {
            uploadedfile.removeClass("form-control-danger");
            uploadedfile.addClass("form-control-success");
        }
    }

    $.ajax({
            url: 'gdrive_conn/upload.php', //===PHP file name====
            data:formData,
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
                success(data);
                $('#gdrive-upload-form')[0].reset();

                document.getElementById('file_2').value = "";
                document.getElementById('file_3').value = "";

                var text_done_status = '<a href="#" class="btn btn-success rounded-pill"><i class="ti-check"></i>Saved!</a>';
                $('#text_up_status').html(text_done_status);

                $('#gdrive_owned_files').DataTable().ajax.reload();
                
    }).fail(function (e) {
            error();
    });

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
});  

</script>