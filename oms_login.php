<?php
session_start();
include 'conndb.php';

if(!isset($_GET['user_types'])) {
    die("Access denied.");
}

    $user_types = $_GET['user_types'] ?? NULL;
    $branch_id = $_GET['branch_id'] ?? NULL;
    $department = $_GET['department'] ?? NULL;

    $session_admin = '';

    if($user_types == 'Branch') {
        $SelectQuery = "SELECT *
                        FROM rm_system_users T1
                            LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
                    WHERE T1.branch_id = '$branch_id' AND 
                          T1.user_type = 'BRANCH'
                    LIMIT 1";

    } else if($user_types == 'Head Office') {
        $SelectQuery = "SELECT * 
                        FROM rm_system_users T1 
                            LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
                    WHERE T1.department = '$department' AND 
                          T1.user_type = 'HO' AND 
                          T1.department IS NOT NULL 
                    LIMIT 1";
    } else if($user_types == 'Administrator') {
        $SelectQuery = "SELECT * 
                        FROM rm_system_users T1 
                            LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
                    WHERE T1.department = '$department' AND 
                          T1.user_type = 'HO' AND 
                          T1.department IS NOT NULL 
                    LIMIT 1";
        $session_admin = 'admin';
    }

    $dispRM_users = $myquery->query($SelectQuery);

    if ($dispRM_users && $dispRM_users->num_rows > 0) {
        $auth_user = $dispRM_users->fetch_assoc();
        $_SESSION['valid'] = true;
        $_SESSION['timeout'] = time();
        $_SESSION['cfsv2_id'] = $auth_user['users_num'] ?? NULL;
        $_SESSION['usercode'] = $auth_user['user_code'] ?? NULL;
        $_SESSION['json'] = $auth_user['gdrive_api_json'] ?? NULL;
        $_SESSION['json_email'] = $auth_user['gdrive_api_email'] ?? NULL;
        
        $_SESSION['full_name'] = $auth_user['full_name'] ?? NULL;
        $_SESSION['new_storage'] = $auth_user['new_storage'] ?? NULL;
        $_SESSION['user_type'] = $auth_user['user_type'] ?? NULL;

        $_SESSION['admin'] = $session_admin;

        if($_SESSION['user_type'] == 'HO'){
            header("location: rmsystems.php");
        } else{
            header("location: rmsystems.php?mydrive");
        }
    } else {
        echo "<script>
                    alert('Access denied');
                    window.close();
                </script>";
        exit;
    }
