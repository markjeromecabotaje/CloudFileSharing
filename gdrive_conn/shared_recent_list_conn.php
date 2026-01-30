<?php 
    @ob_start();
    @session_start();

    include '../conndb.php';
    include 'google_client_conn.php';
    require '../gdrive/vendor/autoload.php';

    function getRecentSharedFiles(){

        // Intiantiate Variable
        global $new_storage,$json,$full_name,$json_email;

        // Adjustment new storage
        if($new_storage == '1'){      
            $client = getGoogleClient($new_storage,$json,$json_email);
            $service = new Google_Service_Drive($client);

            // Fetching of all files in specific folder
            $optParams = [
                'pageSize' => 10,
                'q' => "name='{$_SESSION['full_name']}' and trashed=false and mimeType='application/vnd.google-apps.folder'",
                'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
                'orderBy' => 'folder desc,modifiedTime desc'
            ];
        // End of new storage
        }else{
            $client = getGoogleClient($new_storage,$json,$json_email);
            $service = new Google_Service_Drive($client);

            //change  CFS folder here if exist
            $optParams = [
                'pageSize' => 10,
                'q' => "mimeType!='application/vnd.google-apps.folder'",
                'fields' => 'files(id, name,modifiedTime,owners), nextPageToken',
                'orderBy' => 'folder desc,modifiedTime desc'
            ];
        }
        
        // Returning of all files
        return @$service->files->listFiles($optParams);
    }

    function getAllFilesInFolder($folderId, &$allFiles = [])
    {
        // Intiantiate Variable
        global $new_storage,$json,$full_name,$json_email;

            $client = getGoogleClient($new_storage,$json,$json_email);
            $service = new Google_Service_Drive($client);

            // 1️⃣ Fetch items inside the folder
            $params = [
                'pageSize' => 30,
                'q' => "'{$folderId}' in parents and trashed=false",
                'fields' => 'nextPageToken, files(id, name, mimeType, modifiedTime,webViewLink,webContentLink,owners)',
                'orderBy' => 'folder desc,modifiedTime desc',
                'pageToken' => $pageToken
            ];

            $results = $service->files->listFiles($params);

            foreach ($results->files as $k => $file ) {

                    if ($file['mimeType'] === 'application/vnd.google-apps.folder') {
                    // 🔁 If item is a folder, search inside it
                    getAllFilesInFolder($file['id'], $allFiles);
                    } else {
                        $date_today  = date('Y-m-d');
                        $time_modified = date('Y-m-d' , strtotime($file['modifiedTime']));

                        if($date_today == $time_modified){
                            
                            if(count($allFiles) < 10){
                                // ✅ It's a file → add to final list
                                $allFiles[] = [
                                    'name' => $file['name'],
                                    'id' => $file['id'],
                                    'mimeType' => $file['mimeType'],
                                    'modifiedTime' => date('F d, Y h:i a', strtotime($file['modifiedTime'])),
                                    'webViewLink' => $file['webViewLink'],
                                    'webContentLink' => $file['webContentLink'],
                                    'owners' => $file['owners'][0]['emailAddress'],
                                ];
                            }else {
                                break;
                            }

                        }


                      
                    }
            }

            return $allFiles;
    }

?>