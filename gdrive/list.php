<?php 
error_reporting(E_ALL);
ini_set('display_errors', true);
include '../conndb.php';
include_once __DIR__ . '/includes/css_header.php'; 

require_once 'classes/DriveFileManager.php'; 

$DriveFileManager = new DriveFileManager();

if( isset( $_POST['create-permission-submit'] ) ){

    $DriveFileManager->createPermission( );
    return redirect('list.php');
}

if( isset( $_GET['remove-permission-id'] ) ){

    $DriveFileManager->removePermission( );
    return redirect('list.php');
}

// download File
if( isset( $_GET['download-file-id'] ) && !empty( $_GET['download-file-id'] ) ){
    $DriveFileManager->downloadFile( $_GET['download-file-id'], $_GET['name'] );
}

// Advance Search 
[

    'nextPageToken' => $nextPageToken,
    'list' => $list,
] = $DriveFileManager->get();

$query_array = [];
foreach( $_GET as $k => $v ){

    if( ! is_array( $v ) ){
        $query_array[] = $k.'='.$v;
    } else {
        $sub_query_array = [];
        foreach( $v as $kk => $vv ){
            $sub_query_array[] = $k."[" . $kk . "]=".$vv;
        }
        $query_array[] = implode( '&', $sub_query_array );
    }
}

$query_string = implode( '&', $query_array )."&";

// order and sort
$sort_type = ( !empty( $_GET['sort_type'] ) && $_GET['sort_type'] == "desc" )? "asc" : "desc";

?>

<body>
    <form action="" method="get" >
        <div class="container-fluid">
            <h2>My Drive Files and Folders </h2>
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="advance Search-tab" data-toggle="tab" href="#advance Search" role="tab" aria-controls="advance Search" aria-selected="true">Advance Search</a>
                </li>
            </ul>
			
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="advance Search-tab" role="tabpanel" aria-labelledby="advance Search-tab">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="">Search</label>
                            <input type="search" class="form-control" name="search" value="<?php echo (!empty( $_GET['search'] ) )? $_GET['search'] : ''; ?>" >
                            <p><small>You can also search inside a specific folder by selecting checkboxes.</small></p>
                        </div>

                        <div class="col-md-4">
                            <label for="">File Extensions</label>
                            <input type="file_extensions" class="form-control" name="file_extensions" value="<?php echo (!empty( $_GET['file_extensions'] ) )? $_GET['file_extensions'] : ''; ?>" >
                            <p><small>You can also search multiple files extension separated by comma.</small></p>
                        </div>                        
                    </div>

                    <div class="row" style="margin-top: 2px;" >
                        <div class="col-md-4" >
                            <label for="search_in_parent_folder"><input type="checkbox" name="search_in_parent_folder" value="1" <?php echo (!empty( $_GET['search_in_parent_folder'] ) )? 'checked="checked"' : ''; ?> > Search Only in Root/Parent Folder</label>
                        </div>

                        <div class="col-md-4" >
                            <label for="show_from_trashed"><input type="checkbox" name="show_from_trashed" value="1" <?php echo (!empty( $_GET['show_from_trashed'] ) )? 'checked="checked"' : ''; ?> > Include search results from Trashed also</label>
                        </div>

                        <div class="col-md-4" >
                            <label for="exclude_from_trashed"><input type="checkbox" name="exclude_from_trashed" value="1" <?php echo (!empty( $_GET['exclude_from_trashed'] ) )? 'checked="checked"' : ''; ?> > Exclude trashed items from search result.</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4" style="margin-top: 32px;" >
                            <button type="submit" name="advance-search-submit-button" class="btn btn-info" >Advance Search</button>
                            <a href="list.php" class="btn btn-warning" >Reset Search results</a>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-3" >
                    <label for="">Max Results</label>
                    <input type="number" min="1" max="1000" name="max_results" value="<?php echo ( !empty( $_GET['max_results'] ) )? $_GET['max_results'] : 10; ?>" >
                </div>
            </div>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                    <th> <input type="checkbox" value="" > </th>
                    <th><a href="list.php?<?php echo $query_string; ?>&orderBy=name&sort_type=<?php echo ( !empty( $sort_type ) )? $sort_type : 'ASC'; ?>">Files/Folders ( <?php echo ucfirst($sort_type); ?> ) </a></th>
                    <th>Mime Type</th>
					<th>Date</th>
                    <th>Permissions</th>
					
                    </tr>
                </thead>
                <tbody>
                    <?php if( !empty( $list ) ){ ?>
                        <?php foreach( $list as $k => $item ){  //dd($item); ?>
                        <tr>
                            <td> 
                                <input type="checkbox" name="selected-files-folders[]" value="<?php echo $item['id']; ?>" > 
							
                                <?php foreach( $item['parents'] as $kk => $parent ){ ?>
                                    <input type="hidden" name="parent_ids[]" value="<?php echo $parent; ?>" > 
                                <?php } ?>
                            </td>
                            <td>
                                <p style="margin:0;" ><?php echo $item['name']; ?> </p>
									

                                <p style="margin:0;" >
								<?php if($item['mimeType'] != 'application/vnd.google-apps.folder') { ?>
									<?php if( $item['trashed'] ){ ?>
                                    <span class="badge badge-danger">Trashed</span>
                                    <?php } ?>
                                    <!-- <a href="list.php?download-file-id=<?php echo $item['id']; ?>&name=<?php echo $item['nam0e']; ?>" target="_blank" class="badge badge-success">Download</a>-->
                               
									<a href="<?php echo $item['webContentLink']; ?>" target="_blank" class="badge badge-primary">Download</a>
                                    <a href="<?php echo $item['webViewLink']; ?>" target="_blank" class="badge badge-warning">View</a>
									<?php } ?>
                                </p>
                            </td>
                            <td><?php echo $item['mimeType'] ?></td>
							<td><?php $source = strtotime( $item['modifiedTime']); date_default_timezone_set('asia/Taipei');
									echo date('m-d-Y h:i A ', $source);?></td>
                            <td>
                                <!-- set code here if not file owner--><?php if( empty( $item->getPermissions( ) ) )  { ?> <?php foreach( $item->getPermissions( ) as $permission2 ){ 
																																								echo "<p>" .$permission2['type']. "</p>";
																																															}  }?>
                                <?php if( !empty( $item->getPermissions( ) ) )  { ?>
								<button type="button" onclick="create_permission_modal(`<?php echo $item['id']; ?>`,`<?php echo $item['name']; ?>`)" class="btn btn-success btn-sm" > Create New Permission </button>
                                    <table border="1"  style="border-collapse: collapse;" >
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Role</th>
                                                <th>Display Name</th>
                                                <th>Email Address</th>
                                                <th>Domain</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach( $item->getPermissions( ) as $permission ){ ?>
                                                <tr>
                                                    <td> <?php echo $permission['type']; ?> </td>
                                                    <td> <?php echo $permission['role']; ?> </td>
                                                    <td> <?php echo ( !empty( $permission['displayName'] ) )? $permission['displayName'] : '-'; ?> </td>
                                                    <td> <?php echo ( !empty( $permission['emailAddress'] ) )? $permission['emailAddress'] : '-'; ?> </td>
                                                    <td> <?php echo ( !empty( $permission['domain'] ) )? $permission['domain'] : '-'; ?> </td>
                                                    <td> 
                                                        <a href="list.php?remove-permission-id=<?php echo $permission['id'] ?>&file_id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm"  >Remove</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?> 
                        <tr>
                            <td colspan="3" >No results found.</td>
                        </tr>    
                    <?php } ?>
                </tbody>
            </table>

            <br>
            <ul class="pagination pagination-sm">
                <li class="page-item"><a class="page-link" href="list.php?nextPageToken=<?php echo $nextPageToken; ?>" >Next</a></li>
            </ul>
            
        </div>
    </form>

    <div class="modal fade" id="create_permission_modal">
        <div class="modal-dialog modal-sm">
        <div class="modal-content">        
            <!-- Modal Header -->
            <div class="modal-header">
                <h6 class="modal-title">Create Permission for <span id="permission_for_name" ></span> </h6>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>
            
            <!-- Modal body -->
            <div class="modal-body">
                <form action="list.php" method="post">
                    <input type="text" name="file_id" id="file_id" value="" >
                    <div class="row">
                        <div class="col-md-12">
                            <label for="">Permission Type</label>
                            <select class="form-control" onchange="permission_type_changed( this )" name="type" id="type" required="required" >
                                <option value="">Choose One</option>
                                <option value="user">User</option>
                                <option value="group">Group</option>
                                <option value="domain">Domain</option>
                                <option value="anyone">Anyone</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label for="">Role</label>
                            <select class="form-control" name="role" id="role" required="required" >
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
                        <div class="col-md-12" id="template-div" >
                            
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;" >
                        <div class="col-md-12"  >
                            <button type="submit" name="create-permission-submit" class="btn btn-info" >Create Permission</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Modal footer -->
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
            
        </div>
        </div>
    </div>

    <script>
        let create_permission_modal_element = document.getElementById('create_permission_modal');

   
            function create_permission_modal( file_id, name ){
                create_permission_modal_element.querySelector('#file_id').value = file_id;
                create_permission_modal_element.querySelector('#permission_for_name').innerText = name;
                $('#create_permission_modal').modal('show');
            }     

        

        function permission_type_changed( element ){
            let ctx = ``;
            if( element.value == "user" ){
                ctx = `
                    <label for="">Email Address</label>  
                    <select name="emailAddress" class="form-control" required="required" >
						<?php 
							@session_start();
								$host = 'localhost';
								$host_user = 'dxzuuxfgdy';
								$host_pass = 'KR7gayQ5Ms';
								$db_name = 'dxzuuxfgdy';
								
								$myquery = new mysqli($host,$host_user,$host_pass,$db_name) or die($myquery->error);
									
								$queryUser2 = $myquery->query("Select * From `rm_system_users` T1 
												  LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
												  LEFT JOIN `rm_system_branch` T3 ON T2.`branch` = T3.`branch_id` ");
								while ($dispUser = $queryUser2->fetch_assoc()){
                                ?>
								<option value="<?php echo "".$dispUser['gdrive_api_email'].""  ?>"><?php echo "".$dispUser['branch_name']."" ?></option>
                                <?php } ?> </select>
						`;
            } 

            if( element.value == "domain" ){
                ctx = `
                    <label for="">Domain name</label>  
                    <input type="text" name="domain" class="form-control" value="" required="required" >
                `;
            } 

            create_permission_modal_element.querySelector('#template-div').innerHTML = ctx;
        }
    </script>

</body>
</html>