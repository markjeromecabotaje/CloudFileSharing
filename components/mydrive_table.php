<!-- Folder Table -->
<table class="table" id="owned" style="width:100%;">
    <thead>
        <tr>
                <th style="width:5%;">Folder Name</th>
                <th style="width:5%;">Permission Info</th>
        </tr>
    </thead>
    <tbody>
      
    </tbody>
</table>

<!-- Permission Modal -->
<div id="getPermit_Modal" class="modal fade getpermit" role="dialog">
    <div class="modal-dialog  modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                    <h4 class="modal-title"> <?php echo "<button type='button' class='btn btn-success' id='button_fname'>Sharing with"; ?></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>					
            </div>
            <div class="modal-body">
                <div class="col-xl-13">
                    <div class="sub-title"> • Permission List • </div>
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs  tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#permitlist" role="tab">Users</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#createpermit" role="tab">Create New Permission</a>
                            </li>

                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content tabs card-block">
                            <div class="tab-pane active" id="permitlist" role="tabpanel">
                                <div class="card-header">
                                    <h3 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>List of allowed users to</strong></h3></br></br>								
                                    <h4 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>view & download inside this folder</strong></h4>								
                                </div>	
                                <div class="table-responsive">		
                                        <table class='table permissionlist' style='width:130%'>
                                            <thead>
                                                <tr>
                                                            <th style='text-align:center; color:red;'>Display Name</th>
                                                            <th style='text-align:center;'>Permission Type</th>
                                                            <th style='text-align:center;'>Email Address</th>
                                                    </tr>
                                                </thead>
                                            </table>		
                                    </div>
                            </div>
                        
                            <div class="tab-pane" id="createpermit" role="tabpanel">
                                <div class="card-header">
                                    <h4 class='p-1 rounded d-inline' style='background-color:skyblue; color:white;'><strong>*Add new permission here*</strong></h4>							
                                </div>
                                <form role="form" class="createpermit-form" method="post">
                                    <input type="text" name="file_id" id='permit_file_id' value="" hidden readonly>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label for=""  hidden readonly>Permission Type:</label>
                                            <select class="form-control" name="type" id="type" required="required" hidden readonly >
                                                <option value="user">User</option>
                                            </select>
                                        </div>
                                    </div>
                
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label for="" hidden readonly >Role:</label>
                                            <select class="form-control" name="role" id="role" required="required" hidden readonly >
                                                <!--<option value="">Choose One</option>-->
                                                <!--<option value="organizer/owner">Organizer/owner</option>
                                                <!--<option value="fileOrganizer">FileOrganizer</option>
                                                <!--<option value="writer">Writer</option> -->
                                                <option value="commenter">Commenter</option>
                                                <!--<option value="reader">Reader</option> -->
                                            </select>
                                        </div>
                                    </div>
                
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label for="">Branch User:</label>
                                                <select name="emailAddress[]" class="form-control emailAddress" required="required" multiple >
                                                    <option value="">Choose Branch </option>
                                                    <?php $get_branch = $myquery->query("Select * From `rm_system_users` T1 
                                                                                                    LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id`  
                                                                                                    LEFT JOIN `rm_system_branch` T3 on T2.branch = T3.branch_id ORDER BY `branch_name` ASC");			
                                                                    while($row_b = $get_branch->fetch_assoc()){ 
                                                    ?>
                                                                    <option value="<?php echo $row_b['gdrive_api_email'];?>"><?php echo $row_b['branch_name'];?></option>
                                                                    <?php }?> 
                                                </select>	
                                        </div>
                                    </div>
                
                                    <div class="row" style="margin-top: 15px;" >
                                        <div class="col-md-12"  >
                                            <button type="submit" name="create-permission-submit" class="btn btn-info" >Create Permission</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                        </div>	
                    </div>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> 

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<script>
$('#owned').dataTable({
    processing : true,
    destroy : true,
    columnDefs : [
        { "searchable": false, "targets": 1 }
    ],
    order: [
            [ 0, 'asc' ]
    ],
    ajax : {
        type : 'POST',
        dataSrc : "",
        url : '../gdrive_conn/drivelist_owned.php',
    },
    columns : [
        {"data" : function(row, type, set){
            return '<i class="ti-folder"></i><a href="rmsystems.php?mydrive&&id='+ row.folder_id +'&&foldername='+ row.folder_name +'&&email='+ row.folder_email +'">&nbsp&nbspSharing with ' + row.folder_name + '</a>';
        }},
        {"data" : function(row, type, set){
            var new_storage = row.new_storage;
            var disabled_btn = null;

            if(new_storage == 1){
                disabled_btn = 'disabled';
            }

            return '<button type="button" class="btn btn-success permit_button" data-toggle="modal" data-id="'+ row.folder_id +'" data-filename="'+ row.folder_name +'" data-target="#getPermit_Modal" '+ disabled_btn +'>Check Permission </button>';
        }}

    ]
});
</script>