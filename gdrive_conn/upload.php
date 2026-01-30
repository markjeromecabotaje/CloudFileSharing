<?php
error_reporting(E_ERROR | E_PARSE);
date_default_timezone_set('Asia/Manila');	
//require __DIR__ . '/google-drive.php'; // include google drive client API
require_once '../gdrive/vendor/autoload.php';
include '../../conndb.php';
include '../../cfs_functions.php';

include 'google_client_conn.php';
session_start();

$date = new DateTime('now', new DateTimeZone('Asia/Manila'));
$date_now = $date->format('m/d/Y');	

// Basic date string (you were using m/d/Y in your code)
$date = new DateTime('now', new DateTimeZone('Asia/Manila'));
$date_now = $date->format('m/d/Y');

// Get client (ensure getGoogleClient returns an authenticated Google_Client)
$client = getGoogleClient($new_storage, $json, $json_email);
if (!$client) {
    echo "ERROR: Google client not initialized.";
    exit;
}

// Create Drive service
$service = new Google_Service_Drive($client);

	// Ensure files were sent
	if (!isset($_FILES['file'])) {
		echo "No files uploaded (no \$_FILES['file']). Make sure form has enctype=\"multipart/form-data\" and input name=\"file[]\".";
		exit;
	}

	// Check POST values we expect
	$parent_folder_id_link = isset($_POST['existFolder']) ? $_POST['existFolder'] : null;
	$custom_fname = isset($_POST['custom_fname']) ? $_POST['custom_fname'] : null;
	$root_fname = isset($_POST['root_fname']) ? $_POST['root_fname'] : null;
	$current_User = isset($_POST['current_User']) ? mysqli_real_escape_string($myquery, $_POST['current_User']) : null;
	$create_folder_name = isset($_POST['foldername']) && $_POST['foldername'] !== '' ? $_POST['foldername'] : $date_now;


	// create / get folder id (pass parent id explicitly)
	$folder_id = create_folder2($service, $create_folder_name, $parent_folder_id_link);

	$files_count = count($_FILES['file']['name']);
	$uploaded_count = 0;
	$concat_email = [];

	for ($i = 0; $i < $files_count; $i++) {
		$error = $_FILES['file']['error'][$i];
		$tmp_name = $_FILES['file']['tmp_name'][$i];
		$orig_name = $_FILES['file']['name'][$i];
		$size = $_FILES['file']['size'][$i];

		if ($error !== UPLOAD_ERR_OK) {
			echo "Skipping {$orig_name} — upload error code: {$error}<br>";
			continue;
		}

		if (!is_uploaded_file($tmp_name)) {
			echo "Skipping {$orig_name} — not an uploaded temp file.<br>";
			continue;
		}

		// Move to local temp directory first
		$local_path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . basename($orig_name);
		if (!move_uploaded_file($tmp_name, $local_path)) {
			echo "Failed to move uploaded file {$orig_name} to {$local_path}.<br>";
			continue;
		}

		// Upload to Google Drive
		$success = insert_file_to_drive($service, $local_path, $orig_name, $folder_id);

		// delete local temp copy
		if (is_file($local_path)) {
			unlink($local_path);
		}

		if ($success) {
			$uploaded_count++;
		} else {
			echo "Failed to upload {$orig_name} to Google Drive.<br>";
		}
	}



	// After uploading: create notifications (only if folder and service exist)
	if ($folder_id && $service) {
		// list permissions for parent folder (existFolder)
		if ($parent_folder_id_link) {

			$parameters = ['fields' => 'permissions(emailAddress,role)'];
			$permissions = $service->permissions->listPermissions($parent_folder_id_link, $parameters);
			$to_id = null;

			foreach ($permissions->getPermissions() as $permission) {
				$to_id = isset($permission['emailAddress']) ? $permission['emailAddress'] : null;

				if ($to_id != null && $to_id != ''){

					$rename_msg_email = retrieve_name_uploadto($to_id);
					$rename_email = ($rename_msg_email == "Me" || $rename_msg_email == "") ? null : $rename_msg_email;
					$concat_email[] = $rename_email;

					$owner = ($to_id == $_SESSION['json_email']) ? 'Y' : 'N';
					$date_db = date('Y-m-d');
					$timeupload = date('H:i:s');
					$countupload = $files_count;
					$full_date = $date_db . " " . $timeupload;

					$brName = $root_fname ?: $create_folder_name;

					$stmt = $myquery->prepare("INSERT INTO `rm_system_notify` (`from_user`, `to_user`,`permit_owner`, `date_time`, `notify_status`,`time_upload`,`count`,`full_date`,`folder_name`,`file_id`,`root_fname`,`custom_fname`) 
						VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
					if ($stmt) {
						$notify_status = "0";
						$stmt->bind_param("sssssiisssss", $current_User, $to_id, $owner, $date_db, $notify_status, $timeupload, $countupload, $full_date, $brName, $parent_folder_id_link, $root_fname, $custom_fname);
						$stmt->execute();
						$stmt->close();
					}
				}


			}

			// Clean any null to_user rows
			$myquery->query("DELETE FROM `rm_system_notify` WHERE `to_user` IS NULL OR `to_user` = ''");

		}
	}

$push_two = implode(", ", array_filter($concat_email));
echo "Successfully uploaded {$uploaded_count} / {$files_count} files. Shared with: {$push_two}";

return ;

// Functions 

// ---------------- functions ----------------

function check_folder_exists2($service, $folder_name, $parent_folder_id = null) {
    $q = "mimeType='application/vnd.google-apps.folder' and name='" . addslashes($folder_name) . "' and trashed=false";
    if (!empty($parent_folder_id)) {
        $q .= " and '{$parent_folder_id}' in parents";
    }
    $params = ['q' => $q, 'fields' => 'files(id,name)'];
    $res = $service->files->listFiles($params);
    $out = [];
    foreach ($res->getFiles() as $f) {
        $out[] = ['id' => $f->getId(), 'name' => $f->getName()];
    }
    return $out;
}

function create_folder2($service, $folder_name, $parent_folder_id = null) {
    // Check existing
    $folder_list = check_folder_exists2($service, $folder_name, $parent_folder_id);
    if (count($folder_list) > 0) {
        return $folder_list[0]['id'];
    }

    $folder = new Google_Service_Drive_DriveFile();
    $folder->setName($folder_name);
    $folder->setMimeType('application/vnd.google-apps.folder');
    if (!empty($parent_folder_id)) {
        $folder->setParents([$parent_folder_id]);
    }

    $result = $service->files->create($folder, ['fields' => 'id']);
    if ($result && isset($result->id)) {
        return $result->id;
    }
    return null;
}

function insert_file_to_drive($service, $file_path, $file_name, $parent_file_id = null) {
    if (!is_file($file_path) || filesize($file_path) == 0) {
        error_log("Local file missing or empty: {$file_path}");
        return false;
    }

    $file = new Google_Service_Drive_DriveFile();
    $file->setName($file_name);
    if (!empty($parent_file_id)) {
        $file->setParents([$parent_file_id]);
    }

    try {
        $content = file_get_contents($file_path);
        $result = $service->files->create($file, [
            'data' => $content,
            'mimeType' => 'application/octet-stream',
            'uploadType' => 'multipart',
            'fields' => 'id,name,size'
        ]);

        // check returned size or name
        if ($result && $result->getId()) {
            // optionally set permissions / share etc here
            return true;
        }
    } catch (Exception $e) {
        error_log("Drive upload error for {$file_name}: " . $e->getMessage());
    }

    return false;
}

function retrieve_name_uploadto($api_email) {
	global $myquery;

    $api_email = $myquery->real_escape_string($api_email);
    $sql = "SELECT T1.user_code FROM `rm_system_users` T1 
            LEFT JOIN `rm_system_driveinfo` T2 ON T1.drive_id=T2.drive_id 
            WHERE `gdrive_api_email` = '$api_email' LIMIT 1";
    $db_search = $myquery->query($sql);
    if ($db_search && $row = $db_search->fetch_assoc()) {
        return $row['user_code'];
    }
    return $api_email;
}


?>
