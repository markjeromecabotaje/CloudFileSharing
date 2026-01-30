<?php
/*
* iTech Empires:  Export Data from MySQL to CSV Script
* Version: 1.0.0
* Page: Export
*/

// Database Connection
include "conndb.php";

// get Users
$query = "SELECT from_user,to_user,date_time,time_upload,count,folder_name FROM `rm_system_notify` where from_user != 'admin' and from_user != '' GROUP BY from_user,date_time,time_upload";
if (!$result = mysqli_query($myquery, $query)) {
    exit(mysqli_error($myquery));
}

$users = array();
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Notify.csv');
$output = fopen('php://output', 'w');
fputcsv($output, array('from_user', 'To user', 'Date', 'Time Upload','Count','Foldername'));

if (count($users) > 0) {
    foreach ($users as $row) {
        fputcsv($output, $row);
    }
}
?>