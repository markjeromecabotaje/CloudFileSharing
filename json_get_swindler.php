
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
        "sss" => 			utf8_encode($row['sss_num']),
        "surname" => 		utf8_encode($row["surname"]),
        "fname" => 			utf8_encode($row["firstname"]),
        "mname" => 			utf8_encode($row["middle_name"]),
        "suffix" => 		utf8_encode($row['suffix']),
        "ptype" => 			utf8_encode($row['pension_type']),
        "branch" => 		utf8_encode($row['branch']),
        "o_lending" => 		utf8_encode($row['other_lending']),
        "swindler_type" =>  utf8_encode($row['swindler_type']),
        "action" => $action
    );
}
echo json_encode($data);


?>


