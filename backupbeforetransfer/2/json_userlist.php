
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Manila');	


$sql = "SELECT * FROM `rm_system_users`";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
    $action =  "<button class='btn btn-success userget' data-toggle='modal' data-target='#update_user_modal' data-fname='".$row['full_name']."' data-username='".$row['user_code']."' data-id='".$row['users_num']."'>Update</button>";
    $swind_id =  "<input type='text' name='swind_id' value=". $row['users_num'] ."  readonly>";
    $data[] = array( 
        "name" => $row['full_name'],
        "usercode" => $row["user_code"],
        "password" => $row["pword"],
        "action" => $action
    );
}
echo json_encode($data);


?>


