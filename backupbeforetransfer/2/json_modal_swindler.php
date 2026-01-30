
<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Taipei');	

$id_swind = $_POST['update_id'];
$sql = "SELECT * FROM `swindlers` WHERE `id` = '$id_swind'";
$exec = mysqli_query($myquery, $sql);

while ($row = mysqli_fetch_assoc($exec)) {
    $data[] = array( 
        "sss" => $row['sss_num'],
        "surname" => $row["surname"],
        "fname" => $row["firstname"],
        "mname" => $row["middle_name"],
        "suffix" => $row['suffix'],
        "ptype" => $row['pension_type'],
        "swindler_type" => $row['swindler_type'],
        "branch" => $row['branch'],
        "o_lending" => $row['other_lending'],
        "swind_id" => $row['id']
    );
}
echo json_encode($data);


?>


