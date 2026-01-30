
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Taipei');	

$id_swind = $_POST['update_id'];
$sql = "SELECT * FROM `swindlers` WHERE `id` = '$id_swind'";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
    $data[] = array( 
        "sss" => 			utf8_encode($row['sss_num']),
        "surname" => 		utf8_encode($row["surname"]),
        "fname" => 			utf8_encode($row["firstname"]),
        "mname" => 			utf8_encode($row["middle_name"]),
        "suffix" => 		utf8_encode($row['suffix']),
        "ptype" => 			utf8_encode($row['pension_type']),
        "swindler_type" =>  utf8_encode($row['swindler_type']),
        "branch" => 		utf8_encode($row['branch']),
        "o_lending" =>		utf8_encode($row['other_lending']),
        "swind_id" => 		utf8_encode($row['id'])
    );
}
echo json_encode($data);


?>


