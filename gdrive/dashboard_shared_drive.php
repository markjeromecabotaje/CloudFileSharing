<?php
error_reporting(E_ERROR | E_PARSE);
session_start();
require __DIR__ . '/vendor/autoload.php';

require __DIR__ . '/functions.php';

  $client = new Google_Client();
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setAuthConfig('json/'. $_SESSION['json'] . '.json');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setSubject($_SESSION['json_email']);
  $client->setAccessType('offline');
		
function get_files_and_folders(){
    $service = new Google_Service_Drive($GLOBALS['client']);

    $parameters['q'] = "sharedWithMe";
    $parameters['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks,owners), nextPageToken'; 
		
    $files = $service->files->listFiles($parameters);
    
    echo "<ul>";
    foreach( $files as $k => $file ){
		
		
		echo "<li> {$file['name']} - {$file['id']} ---- ".$file['mimeType'];

            try {
                // subfiles
				$parameters2['q'] = "'{$file['id']}' in parents";
				$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks,owners), nextPageToken'; 
                $sub_files = $service->files->listFiles($parameters2);
                echo "<ul>";
                foreach( $sub_files as $kk => $sub_file ) {
					
					
                    echo "<li> {$sub_file['name']} --- {$sub_file['id']} --- {$sub_file['webContentLink']}  ---- ". $sub_file['mimeType'] ." </li>";
					
					
					try {
							// subfiles
							$subfiles_2['q'] = "'{$sub_file['id']}' in parents";
							$subfiles_2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks,owners), nextPageToken'; 
							$sub_files_two_2 = $service->files->listFiles($subfiles_2);
							echo "<ul>";
							foreach( $sub_files_two_2 as $uu => $sub_file_2 ) {
									
									 echo " <li> {$sub_file_2['name']} - {$sub_file_2['id']}  ---- ". $sub_file_2['mimeType'] ." --- ";
								 
								 echo "<a href=" .$sub_file_2['webContentLink'] ." target='_blan'> Download</a>";
								 echo " or<a href=" .$sub_file_2['webViewLink'] ." target='_blan'> View File</a>";
								echo "</li>";
							}
							echo "</ul>";
						} 
					catch (\Throwable $th) {
						// dd($th);
						}
                }
                echo "</ul>";
				
            } 

			catch (\Throwable $th) {
                // dd($th);
            }
        
        echo "</li>";
    }
    echo "</ul>";
}

echo "These are files shared to you from other branch";
get_files_and_folders();


?>