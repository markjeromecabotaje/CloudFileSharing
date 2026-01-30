<?php
error_reporting(E_ERROR | E_PARSE);

require __DIR__ . '/vendor/autoload.php';
include '../conndb.php';
require __DIR__ . '/functions.php';

define( 'project_root', 'C:/xampp/htdocs/rm_system/' );

class DriveAuth{

    protected $google_client;
    protected $token_path = project_root.'gdrive/token.json';
    protected $verification_code_path = 'verification-code.json';

    // Use the token_path if you are using local path adjusted by mark
    protected $live_token_path = 'token.json';

    public function __construct()
    {
        $this->setClient(); 
    }

    public function getClient(){
        return $this->google_client;
    }

    public function setClient(){
		
        $this->google_client = new Google_Client();
        $this->google_client->setApplicationName('Google Drive API PHP Quickstart');
        $this->google_client->setAuthConfig('json/'. $_SESSION['json'] . '.json');
        $this->google_client->setScopes(Google_Service_Drive::DRIVE);
        $this->google_client->setAccessType('offline');

        // New adjustment commonwealth testing
        if($_SESSION['new_storage'] == '1'){
            $this->google_client->setSubject('ef-cfsv2@efcfsv2.net');
        }else{
            $this->google_client->setSubject($_SESSION['json_email']);
        }
        
    }

    public function checkTokenExists(){  
        try {
            $is_token_exists = false;
            // check if file exists
            // after success you will see token.json file into your project
            if (file_exists( $this->live_token_path ) || file_exists($this->token_path)) { 
                $accessToken = $_SESSION['accessToken']; 
							//json_decode(file_get_contents( $this->token_path ), true);
                $this->google_client->setAccessToken($accessToken);

                if ( !$this->google_client->isAccessTokenExpired()) {
                    $is_token_exists = true;
                }
            } else {
                echo "It looks like You're not logged in <a href='../index.php'>Login Page</a>";
                exit;
            }
        } catch (\Exception $e) {
            $is_token_exists = false;
        }

        return $is_token_exists;
    }

    public function generateNewTokenViaRefreshToken(){
        try {
            $is_success = false;
            // if token does not exists
            if( !$this->checkTokenExists() ){
                // Refresh the token if possible, else fetch a new one.
                if ( $this->google_client->getRefreshToken()) {
                    $this->google_client->fetchAccessTokenWithRefreshToken( $this->google_client->getRefreshToken() );
                    $is_success = true;
                }
            }

        } catch (\Exception $e) {
            $is_success = false;
        }

        return $is_success;
    }

    public function getRequestAuthorizationUrl(){
        try {
            $url = $this->google_client->createAuthUrl();
        } catch (\Exception $e) {
            $url = null;
        }

        return $url;
    }

    public function processAuthCode( $code ){
        try {
            
            $is_authorized = false;

            $code = trim($code);
            $access_token = $this->google_client->fetchAccessTokenWithAuthCode( $code );
            $this->google_client->setAccessToken($access_token);

            // Check to see if there was an error.
            if (array_key_exists('error', $access_token)) {
                throw new Exception(join(', ', $access_token));
            }

            // Save the token to a file and set permissions.
            if (!file_exists(dirname( $this->live_token_path ))) {
                mkdir(dirname( $this->live_token_path ), 0700, true);
            }
            file_put_contents( $this->live_token_path, json_encode( $this->google_client->getAccessToken() ) );

            $is_authorized = true;
        } catch (\Exception $e) {
            $is_authorized = false;
        }

        return $is_authorized;
    }

    public function getServiceDrive(){
        return ( new Google_Service_Drive( $this->google_client ) );
    }

    public function getDriveFile(){
        return ( new Google_Service_Drive_DriveFile( ) );
    }

}