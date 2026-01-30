<?php
date_default_timezone_set('Asia/Manila');	

	require_once '../../conndb.php';

$file_id = $_POST['file_id'];

$myquery->query("DELETE FROM `memo_file_info` WHERE `memo_file_info`.`file_id` = '$file_id'");

?>