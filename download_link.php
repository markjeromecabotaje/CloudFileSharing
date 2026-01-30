<?php

$filename = $_GET['file'];
$file_url = "gdrive/classes/memofiles/".$filename."";
header('Content-Type: application/octet-stream');
header("Content-Transfer-Encoding: Binary"); 
header("Content-disposition: attachment; filename=\"" . basename($file_url) . "\""); 
ob_clean(); 
flush();
readfile($file_url); 


?>