<?php

	require_once '../../conndb.php';

$s_id = $_POST['s_id'];
$name_cv			= $_POST['name_cv'];
$cv_num		= $_POST['cv_num'];	
$chk_num			= $_POST['chk_num'];
$amount			= $_POST['amount'];
$remarks			= $_POST['remarks'];	
$s_branch			= $_POST['branch_cv'];
$status_branch			= $_POST['status_branch'];		
$status_treasury			= $_POST['status_treasury'];		
$status_remarks			= $_POST['status_remarks'];
$added_by = $_POST['added_by'];
$sql_get = $myquery->query("Select * from `disbursement` where id = '$s_id'");
$results = $sql_get->fetch_assoc();
$k = $results['branch'];
if($s_branch == $k || $s_branch == '' ){
	$branch = $k;
}
else{
	$branch  = $_POST['branch_cv'];
}


	
$myquery->query("UPDATE `disbursement` SET 	`name` = '$name_cv', 
											`cv_num` = '$cv_num',			
											`chk_num` = '$chk_num',			
											`amount` = '$amount',			
											`remarks` = '$remarks',						
											`branch` = '$branch',			
											`added_by` = '$added_by',			
											`status_branch` = '$status_branch',			
											`status_treasury` = '$status_treasury',			
											`status_remarks` = '$status_remarks'			
										WHERE `disbursement`.`id` = '$s_id';");

?>