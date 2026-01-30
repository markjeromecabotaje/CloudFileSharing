
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Manila');	


$sql = "SELECT * FROM `rm_system_users` t1 left join rm_system_branch t2 on t1.branch = t2.branch_id";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
    $action =  "<button class='btn btn-success userget' data-toggle='modal' data-target='#update_user_modal' data-branches='".$row['branches']."'  data-fname='".$row['full_name']."' data-username='".$row['user_code']."' data-id='".$row['users_num']."'>Update</button>";
    $swind_id =  "<input type='text' name='swind_id' value=". $row['users_num'] ."  readonly>";
    $data[] = array( 
        "name" => $row['full_name'],
        "usercode" => $row["user_code"],
        "password" => $row["pword"],
        "branches" => $row["branches"],
        "action" => $action
    );
}
echo json_encode($data);


?>


