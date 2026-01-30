<?php
@ob_start();
@session_start();

include '../conndb.php';
include 'google_client_conn.php';

require '../gdrive/vendor/autoload.php';

date_default_timezone_set('Asia/Manila');

function getOwnedFiles($folder_id){
	// Intiantiate Variable
    global $new_storage,$json,$full_name,$json_email;

	    // Adjustment new storage
        if($new_storage == '1'){      
            $client = getGoogleClient($new_storage,$json,$json_email);
            $service = new Google_Service_Drive($client);

            // Fetching of all files in specific folder
            $optParams = [
                'pageSize' => 1000,
                'orderBy' => "modifiedTime desc",
                'q' => "mimeType!='application/vnd.google-apps.folder' and '$folder_id' in parents",
                'fields' => "files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink), nextPageToken"
            ];
        // End of new storage
        }else{
            $client = getGoogleClient($new_storage,$json,$json_email);
            $service = new Google_Service_Drive($client);

            //change  CFS folder here if exist
            $optParams = [
                'pageSize' => 1000,
                'orderBy' => "modifiedTime desc",
                'q' => "mimeType!='application/vnd.google-apps.folder' and '$folder_id' in parents",
                'fields' => "files(id, name, modifiedTime, mimeType,size,webContentLink,webViewLink), nextPageToken"
            ];
        }
        
        // Returning of all files
        return @$service->files->listFiles($optParams);
}


?>