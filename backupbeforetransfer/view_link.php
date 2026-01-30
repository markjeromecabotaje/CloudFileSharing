<?php

$filename = $_GET['file'];
$file_url = "gdrive/classes/memofiles/".$filename."";
header("Content-type: application/pdf");
header("Content-Disposition: inline; filename=".$filename."");
ob_clean(); 
flush();
readfile($file_url); 


?>