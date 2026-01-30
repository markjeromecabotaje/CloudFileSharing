<?php
@ob_start();
@session_start();
$host = 'localhost';
$host_user = 'everfir1_cfsv2';
$host_pass = 'M@te06:33';
$db_name = 'everfir1_cfsv2db';

	$myquery = new mysqli($host,$host_user,$host_pass,$db_name) or die($myquery->error);

?>