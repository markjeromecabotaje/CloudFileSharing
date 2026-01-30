<?php
date_default_timezone_set('Asia/Manila');	

	require_once '../../conndb.php';

$name_cv			= $_POST['name_cv'];
$cv_num		= $_POST['cv_num'];	
$chk_num			= $_POST['chk_num'];
$amount			= $_POST['amount'];
$remarks			= $_POST['remarks'];
$datetime_cv	= date('m/d/Y h:i:s A');	
$branch			= $_POST['branch'];		
$added_by			= $_POST['added_by'];		
$status_branch			= $_POST['status_branch'];		
$status_treasury			= $_POST['status_treasury'];		
$status_remarks			= $_POST['status_remarks'];


$myquery->query("INSERT INTO `disbursement` (`name`, `cv_num`, `chk_num`, `amount`, `remarks`, `dateTime_created`, `branch`, `added_by`, `status_branch`, `status_treasury`, `status_remarks`) 
										VALUES ('$name_cv', '$cv_num', '$chk_num', '$amount', '$remarks', '$datetime_cv', '$branch', '$added_by', 
												'$status_branch', '$status_treasury', '$status_remarks');");

?>