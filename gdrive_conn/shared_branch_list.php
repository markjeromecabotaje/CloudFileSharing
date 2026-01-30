<?php 
    @ob_start();
    @session_start();

    include '../conndb.php';
    include 'shared_recent_list_conn.php';

    require '../gdrive/vendor/autoload.php';


    $display_branch_json = array();

	//fields can be use files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken
    $user_type = $_SESSION['user_type'] ?? '';

    $exec = NULL;

    // Branch List
    if($user_type == 'BRANCH'){
        $exec = $myquery->query("Select *, T0.users_num AS user_id from `rm_system_users` T0
            LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
            LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
            where status = 1 AND user_id IN (151,163,164,165,166,167)");
    } // HO LIST
    elseif($user_type == 'HO'){
        $exec = $myquery->query("Select * from `rm_system_users` T0
                LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
                LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
                where status = 1
                GROUP BY T1.branch_name");
    } // N/A User Type
    else{
        $exec = $myquery->query("Select * from `rm_system_users` T0
                LEFT JOIN `rm_system_branch` T1 ON T0.branch = T1.branch_id
                LEFT JOIN `rm_system_driveinfo` T2 ON T1.branch_id = T2.branch 
                where status = 99999
                GROUP BY T0.full_name");			
    }

    while ($row = mysqli_fetch_assoc($exec)) {
    
        $display_folder = NULL;
        $avail_btn = NULL;

        $accessible = NULL;
        $storage = NULL;

        if($_SESSION['new_storage'] == $row['new_storage']){
            $accessible = '&nbsp&nbsp<span class="badge badge-success">Accessible</span>';
        }else{
            $accessible = '&nbsp&nbsp<span class="badge badge-danger">Not Accessible Login The New Storage Account</span>';
        }

        if($_SESSION['new_storage'] != $row['new_storage']){
            $avail_btn = "onclick='return false;'";
        }

        $display_branch_json[] = array(
            'users_num' => $row['users_num'],
            'gdrive_api_email' => $row['gdrive_api_email'],
            'full_name' => $row['full_name'],
            'drive_id' => $row['drive_id'],
            'new_storage' => $row['new_storage'],
            'avail_btn' => $avail_btn,
            'branch_name' => $row['branch_name'],
            'accessible' => $accessible,

        );
    }

    echo json_encode($display_branch_json);

    return ;
    
    
   

?>