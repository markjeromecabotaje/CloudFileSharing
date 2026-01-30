<?php
@ob_start();

$host = 'localhost';
$host_user = 'root';
$host_pass = '';
$db_name = 'cfs';

	$myquery = new mysqli($host,$host_user,$host_pass,$db_name) or die($myquery->error);

date_default_timezone_set('Asia/Manila');

$date = new DateTime('now', new DateTimeZone('Asia/Manila'));
@$logged_id = $_SESSION['id'];
@$logged_usergroup = $_SESSION['usergroup'];
@$date_now	= $date->format('Y-m-d H:i:s');
						  
?>