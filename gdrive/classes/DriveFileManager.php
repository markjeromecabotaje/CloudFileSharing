<?php

require_once '../gdrive/DriveAuth.php';

class DriveFileManager{

    protected $google_client = null;
    
    
    public function __construct()
    {
        $this->google_client = new DriveAuth();   
    }
    
    public function get(){ 
        //$this->google_client->checkTokenExists();

        $service = $this->google_client->getServiceDrive();

        $files = $this->google_client->getDriveFile();

        
        $parameters['pageSize'] = ( !empty( $_GET['max_results'] ) )? $_GET['max_results'] : 50;
        $parameters['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
		
        if( !empty( $_GET['nextPageToken'] ) ){
            $parameters['pageToken'] = $_GET['nextPageToken'];
        }

        if( isset( $_GET['advance-search-submit-button'] ) ){
            $query = $this->generateQuery(); 
            $parameters = array_merge( $query,  $parameters );
        }
        
        if( !empty( $_GET['orderBy'] ) ){
            $str = $_GET['orderBy'];

            if( !empty( $_GET['sort_type'] ) ){
                $str .= " ".$_GET['sort_type'];
            }

            $parameters['orderBy']= $str;
        }

        $file_list = $service->files->listFiles($parameters);

        $nextPageToken = '';
        if( !empty( $file_list->nextPageToken ) ){
            $nextPageToken = $file_list->nextPageToken;
        }

        $list = [];

        if( !empty( $file_list ) ){
            foreach( $file_list as $k => $file ){
                array_push( $list, $file );
            }
        }

        return [
            'nextPageToken' => $nextPageToken,
            'list' => $list,
        ];
    }

    public function orderBy(  ){
        $get = $_GET;
        $query = [];


        if( !empty( $get['orderBy'] ) ){
            $str = $get['orderBy'];

            if( !empty( $get['sort_type'] ) ){
                $str .= " ".$get['sort_type'];
            }

            $query['orderBy']= $str;
        }

        return $query;
    }

    public function generateQuery(  ){
        $get = $_GET;
        $query = [];

        if( !empty( $get['search'] ) ){
            $query['q'][] = " name contains '". $get['search'] ."' ";
        }

        if( !empty( $get['search_in_parent_folder'] ) ){
            $query['q'][] = " 'root' in parents ";
        }

        if( !empty( $get['show_from_trashed'] ) ){
            $query['q'][] = " trashed=true ";
        } 

        if( !empty( $get['exclude_from_trashed'] ) ){
            $query['q'][] = " trashed=false ";
        } 

        if( !empty( $get['selected-files-folders'] ) ){
            $array_string = [];
            foreach( $get['selected-files-folders'] as $k => $folder_id ){
                $array_string[] = " '". $folder_id ."' in parents ";
            }
            $array_strings = implode(" or ", $array_string );
            $query['q'][] = " ( " . $array_strings . " ) ";
        }
        
        if( !empty( $get['file_extensions'] ) ){
            
            $mime_types = explode( ',', $get['file_extensions'] );

            $array_strings = [];
            
            if( !empty( $mime_types ) ){
                foreach( $mime_types as $k => $mime_type ){
                    $array_strings[] = " mimeType='".$mime_type."' ";
                }
                $array_strings = implode(" or ", $array_strings );

                $query['q'][] = " ( " . $array_strings . " ) ";
            }

        }

        if( !empty( $query['q'] ) ){
            $query['q'] = implode(" and ", $query['q'] );
        }

        return $query;
    }

    public function downloadFile( $file_id, $name ){
        try {
            $this->google_client->checkTokenExists();

            $service = $this->google_client->getServiceDrive();

            $info = $service->files->get( $file_id, array("alt" => "media") );
        
            $path = project_root.'drive-views/downloads/'.$name;
            
            $outHandle = fopen( $path , "a+");

            while ( ! $info->getBody()->eof()) {
                fwrite( $outHandle, $info->getBody()->read(1024) );
            }

            fclose($outHandle);
            
            return redirect('downloads/'.$name);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function createPermission(){
        try{
            $this->google_client->checkTokenExists();

            $success = false;

            $service = $this->google_client->getServiceDrive();

            $newPermission = new Google_Service_Drive_Permission();
            $newPermission->setType( $_POST['type'] );
            $newPermission->setRole( $_POST['role'] );
    
            if( $_POST['type'] == "user" ){
                $newPermission->setEmailAddress( $_POST['emailAddress'] );
            }
    
            if( $_POST['type'] == "domain" ){
                $newPermission->setDomain( $_POST['domain'] );
            }

            $file_id = $_POST['file_id'];

            $service->permissions->create( $file_id, $newPermission);

            $success = true;
        } catch (\Exception $th) {
            $success = false;
            throw $th;
        }

        return $success;
    }

    public function removePermission(){
        try{
            $this->google_client->checkTokenExists();

            $success = false;

            $service = $this->google_client->getServiceDrive();

            $file_id = $_GET['file_id'];
            $permission_id = $_GET['remove-permission-id'];

            $service->permissions->delete( $file_id, $permission_id);

            $success = true;
        } catch (\Exception $th) {
            $success = false;
            throw $th;
        }

        return $success;
    }

}

?>