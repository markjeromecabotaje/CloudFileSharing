<?php
    @ob_start();
    @session_start();

    include '../conndb.php';
    require '../gdrive/vendor/autoload.php';


    $new_storage = $_SESSION['new_storage'];
    $json = $_SESSION['json'];
    $full_name = $_SESSION['full_name'];
    $json_email = $_SESSION['json_email'];

    function getGoogleClient($new_storage, $json, $json_email) {
        $client = new Google_Client();
        $client->setApplicationName('Google Drive API PHP Quickstart');

        // Select JSON path based on storage type
        if ($new_storage == '1') {
            $client->setAuthConfig('../gdrive/json/' . $json . '.json');
            $client->setSubject('ef-cfsv2@efcfsv2.net'); // Fixed subject for new storage
        } else {
            $client->setAuthConfig(__DIR__ . '/../gdrive/json/' . $json . '.json');
            $client->setSubject($json_email); // Dynamic subject for old storage
        }

        $client->setScopes(Google_Service_Drive::DRIVE);
        $client->setAccessType('offline');

        return $client;
    }
?>