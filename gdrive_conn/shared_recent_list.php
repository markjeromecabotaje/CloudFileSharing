<?php 
    @ob_start();
    @session_start();

    include '../conndb.php';
    include 'shared_recent_list_conn.php';

    require '../gdrive/vendor/autoload.php';

    $shared_recent_json = array();

    $files = getRecentSharedFiles();

    if (count($files->files) > 0) {
        foreach( $files as $k => $file ){ 	
            $rootId = $file['id'];
                    
            // Step 2: Fetch all files (including nested subfolders)
            $allFiles = getAllFilesInFolder($rootId);
            
            echo json_encode($allFiles);
            return ;

        }
	} else {
        echo json_encode($shared_recent_json);
		// echo "❌ Root folder not found.";
	}

   

    return ;


?>