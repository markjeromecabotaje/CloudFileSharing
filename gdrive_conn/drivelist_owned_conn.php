<?php 
    @ob_start();
    @session_start();
    include '../conndb.php';
    include 'google_client_conn.php';

    require '../gdrive/vendor/autoload.php';
    
    function googleClientRootFolder(){
        // Intiantiate Variable
        global $new_storage,$json,$full_name,$json_email;
        
        // Adjustment new storage
        if($new_storage == '1'){
            
            $client = getGoogleClient(1,$json,$json_email);
            $service = new Google_Service_Drive($client);

            //change  CFS folder here if exist
            $root['pageSize'] = 1;
            $root['q'] = "mimeType='application/vnd.google-apps.folder' and name='{$full_name}' and trashed=false";
            $root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 

        // End of new storage
        }else{

            $client = getGoogleClient(0,$json,$json_email);
            $service = new Google_Service_Drive($client);

            //change  CFS folder here if exist
            $root['pageSize'] = 1;
            $root['q'] = "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false";
            $root['fields'] = 'files(id, name, modifiedTime, mimeType), nextPageToken'; 
            
        }

        
        return @$service->files->listFiles($root);
    }

    function getGoogleDriveRootFolder() {
        // Intiantiate Variable
        global $new_storage,$json,$full_name,$json_email;

        // Initialize client
        $client = new Google_Client();
        $client->setApplicationName('Google Drive API PHP Quickstart');
        $client->setAuthConfig( __DIR__ .'/../gdrive/json/' . $json . '.json');
        $client->setScopes(Google_Service_Drive::DRIVE);
        $client->setAccessType('offline');

        // Adjust based on storage type
        if ($new_storage == '1') {
            $client->setSubject('ef-cfsv2@efcfsv2.net');
            $service = new Google_Service_Drive($client);

            $root = [
                'pageSize' => 1,
                'q' => "mimeType='application/vnd.google-apps.folder' and name='{$full_name}' and trashed=false",
                'fields' => 'files(id, name, modifiedTime, mimeType), nextPageToken'
            ];

        } else {
            $client->setSubject($json_email);
            $service = new Google_Service_Drive($client);

            $root = [
                'pageSize' => 1,
                'q' => "mimeType='application/vnd.google-apps.folder' and name='CFSv2' and trashed=false",
                'fields' => 'files(id, name, modifiedTime, mimeType), nextPageToken'
            ];
        }

        // Return the folder result
        return @$service->files->listFiles($root);
    }


?>