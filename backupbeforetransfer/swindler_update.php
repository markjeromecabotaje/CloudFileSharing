<?php

	require_once '../../conndb.php';


$s_id			= $_POST['s_id'];
$sss			= $_POST['sss'];
$surname		= $_POST['sname'];	
$fname			= $_POST['fname'];
$mname			= $_POST['mname'];
$suffix			= $_POST['suffix'];
$pension_type	= $_POST['p_type'];	
$s_branch		= $_POST['branch'];
$swindler_type	= $_POST['swindler_type'];	

$sql_get = $myquery->query("Select * from swindlers where id = '$s_id'");
$resulta = $sql_get->fetch_assoc();
$k = $resulta['branch'];
if($s_branch == $k || $s_branch == '' ){
	$branch = $k;
}
else{
	
	$branch  = $_POST['branch'];
}
		
$o_lend			= $_POST['o_lending'];


$myquery->query("UPDATE swindlers SET sss_num = '$sss',
										surname = '$surname', 
										firstname = '$fname', 
										middle_name = '$mname', 
										suffix = '$suffix', 
										pension_type = '$pension_type', 
										swindler_type = '$swindler_type', 
										branch = '$branch', 
										other_lending = '$o_lend' WHERE swindlers.`id` = '$s_id';");

?>