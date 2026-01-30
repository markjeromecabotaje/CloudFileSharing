<?php
        error_reporting(E_ERROR | E_PARSE);
        session_start();

        // Include and require set here
        include '../conndb.php';
        include 'drivelist_owned_conn.php';
        require '../gdrive/vendor/autoload.php';
        require '../functions.php';

        // Intiantiate all the variable
        $display_data = array();

        // Functions from the drivelist_owned_conn.php
        $rootfolder = googleClientRootFolder();
        $client = getGoogleClient($new_storage,$json,$json_email);

        // Connection to Google Drive
        $service = new Google_Service_Drive($client);

        // Loop to read the folder
        foreach($rootfolder as $pp => $cfsroot){

            // This is the parameter to get the listfile
            $owned_parameters = [
                    'pageSize' => 1000,
                    'q' => "'{$cfsroot['id']}' in parents",
                    'fields' => 'files(id, name,modifiedTime,owners,permissions), nextPageToken'
            ];

            $files = $service->files->listFiles($owned_parameters);

            // Loop the folder
            foreach( $files as $k => $file){
                $owned_folder = NULL;
                $folder_id = $file['id'];
                $folder_name = $file['name'];

                foreach($forlinkowners as $keylink => $getowners2){
                    $owned_folder = $getowners2['emailAddress'];
                }

                // Insert all the folder data 
                $display_data[] = array(
                    'folder_id' => $folder_id,
                    'folder_name' => $folder_name,
                    'folder_email' => $owned_folder,
                    'new_storage' => $new_storage
                );
            }
        }

        // Display the data in the mydrive_table.php
        echo json_encode($display_data); 
        
        return ;
?>