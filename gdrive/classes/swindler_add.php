<?php
@ob_start();
@session_start();
?>

<?php
date_default_timezone_set('Asia/Manila');	

	require_once '../../conndb.php';

$sss			= $_POST['sss'];
$surname		= $_POST['sname'];	
$fname			= $_POST['fname'];
$mname			= $_POST['mname'];
$suffix			= $_POST['suffix'];
$pension_type	= $_POST['p_type'];	
$swindler_type	= $_POST['swindler_type'];	
$branch			= $_POST['branch'];		
$o_lend			= $_POST['o_lending'];
$datetime_swindler	= date('m/d/Y h:i:s A');


$myquery->query("INSERT INTO `swindlers` (`sss_num`, `surname`, `firstname`, `middle_name`, `suffix`, `pension_type`,`swindler_type`, `branch`, `other_lending`,`datetime_created`) 
								VALUES ('$sss','$surname','$fname','$mname','$suffix','$pension_type','$swindler_type','$branch','$o_lend','$datetime_swindler');");

?>