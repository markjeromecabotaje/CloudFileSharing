<?php
    error_reporting(E_ERROR | E_PARSE);
    session_start();

    // Include and require set here
    include '../conndb.php';
    include 'mydrive_owned_folder_conn.php';
    require '../gdrive/vendor/autoload.php';
    require '../functions.php';

    $json_owned_folder = array();

    $getId = $_GET['get_id'];

    $owned_folder = NULL;
    $owned_email = NULL;

    $files = getOwnedFolder($getId);

    foreach( $files as $k => $file ){ 	

        if(strtotime($file['name']) == false){
            $forlinkowners = $file['owners'];

            foreach ($forlinkowners as $pp => $getowner2){
                $owned_email = $getowner2['emailAddress'];
            }

            $json_owned_folder[] = array(
                'file_name' => $file['name'],
                'file_id' => $file['id'],
                'check_folder_time' => strtotime($file['name']),
                'owned_email' => $owned_email,
            );
        }

    }

    echo json_encode($json_owned_folder);

?>