
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Manila');	


$sql = "SELECT * FROM `swindlers`";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
    $action =  "<button class='btn btn-success getswind' data-toggle='modal' data-target='#update_swindler_modal' data-id='".$row['id']."'>Update</button>";
    $swind_id =  "<input type='text' name='swind_id' value=". $row['id'] ."  readonly>";
    $data[] = array( 
        "sss" => $row['sss_num'],
        "surname" => $row["surname"],
        "fname" => $row["firstname"],
        "mname" => $row["middle_name"],
        "suffix" => $row['suffix'],
        "ptype" => $row['pension_type'],
        "branch" => $row['branch'],
        "o_lending" => $row['other_lending'],
        "swindler_type" => $row['swindler_type'],
        "action" => $action
    );
}
echo json_encode($data);


?>


