<?php
@ob_start();
@session_start();

?>
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Taipei');	
$data = array();

$memo_user = $_SESSION['memo_user_id'];

$sql_user = $myquery->query("SELECT * FROM `memo_users` WHERE `docentry_m_users` = '$memo_user'")->fetch_assoc();
$user_name = $sql_user['user_name'];
$user_group = $sql_user['user_group'];
$access_level = $sql_user['access_level'];
$sql = "SELECT t1.file_name,t1.file_id,t1.access_level,t1.user_group,t1.datetime_created,t1.size,t1.parent_id, t2.Access_U
FROM `memo_file_info` t1
INNER JOIN
(
    SELECT file_name,GROUP_CONCAT(t4.`user_name`) AS Access_U
    FROM `memo_file_info` t3
    INNER JOIN `memo_users` t4 ON t3.user_group = t4.user_group
    GROUP BY file_name
) t2
    ON t2.file_name = t1.file_name
	WHERE t1.user_group = '$user_group'
ORDER BY t1.`file_name` DESC
";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
	$no_access = "---";
	if($access_level == '302') {
		$action =  "<button class='btn btn-warning getswind' data-toggle='modal' data-target='#update_modal' data-id='".$row['file_id']."'>Update</button>";
		$list_access = $row['Access_U'];
	}
	elseif ($access_level == '300') {
		$icon = "<i class='ti-trash'></i>";
		$action =  "<button class='btn btn-warning getswind p-1' data-toggle='modal' data-target='#update_modal' data-id='".$row['file_id']."'>
		<i class='ti-check-box'></i>Update</button>&nbsp&nbsp&nbsp
		<button class='btn btn-danger f_id p-1' data-toggle='modal' data-target='#deletefile_modal' data-datecreated='".date_convert_full($row['datetime_created'])."' data-filename='".$row['file_name']."' data-filesize='".format_bytes($row['size'])."' data-id='".$row['file_id']."'>
		 <i class='ti-trash'></i>delete
		</button>";
		$list_access = $row['Access_U'];
	}
	else {
		$action = $no_access;
		$list_access = $user_name ;
	}
	
	$download = "<a href='download_link.php?file={$row['file_name']}' target='_blank' class='badge badge-success'><h5><i class='ti-download'></i></h5> </a>" ;
	$view = "<a href='view_link.php?file={$row['file_name']}' target='_blank' class='badge badge-primary'><h5><i class='ti-eye'></i></h5> </a>" ;
	$size = format_Bytes($row['size']);
	$file_n = "<i class='ti-files'></i> {$row['file_name']}";
	
    $data[] = array( 
        "fileid" => $row['file_id'],
        "filename" => $file_n,
        "a_level" => $row["access_level"],
        "user_group" => $row["user_group"],
        "datetime_c" => $row['datetime_created'],
        "size" => $size,
        "parent_id" => $row['parent_id'],
        "access_list" => $list_access,
        "download" => $download,
        "view" => $view,
        "action" => $action
		
    );
}
echo json_encode($data);


?>


