<?php
include('conndb.php');
include 'cfs_functions.php';
date_default_timezone_set('Asia/Taipei');	
	
$log_userid = $_SESSION['cfsv2_id']; 	
$user_code = $_SESSION['json_email'];

if(isset($_POST['view'])){

// $con = mysqli_connect("localhost", "root", "", "notif");

if($_POST["view"] != '')
{	
    $update_query = "UPDATE `rm_system_notify` SET `notify_status` = 1 WHERE `to_user` LIKE '$user_code' and `permit_owner` = 'N' AND `notify_status`=0";
    $myquery->query($update_query);
}

//Display noti variable $output
			
$query = "SELECT * FROM `rm_system_notify` t1 LEFT JOIN `rm_system_driveinfo` t2 ON t1.from_user = t2.gdrive_api_json WHERE `to_user` LIKE '%$user_code%' and `permit_owner` = 'N' ORDER BY `full_date` DESC LIMIT 20";
$result = $myquery->query($query);
$output = "";
if(mysqli_num_rows($result) > 0)
{
 while($row = mysqli_fetch_array($result))
 {
   $full_date = $row['date_time']. " " . $row['time_upload'];
	$row_count = $row['count'];
	$notify_status = $row['notify_status'];
	
		//word "files" if more than 1
		if($row_count == 1) 
		{
				$fileText = "file";
		}
		elseif($row_count !== 0)  {
				$fileText = "files";
		}
		//-------
		
			if ($notify_status == 0) {
				$td_e = "
						<h5 class='notification-user'>• You have <span style='color:red;'><strong> $row_count New </strong></span> shared $fileText.</h5>
						<p class='notification-msg text-capitalize'>From : </p> <h5 class='text-capitalize'><strong>".$row['from_user']."</strong></h5>
						<p class='text-danger notification-msg text-capitalize d-inline'>Folder Name : </p> <span class='text-capitalize'><strong>".folder_rename($row['folder_name'],"to")."</strong></span></br>
						";
			}
				else {
					$td_e = "<h5 class='notification-user text-capitalize'><strong>".$row['from_user']."</strong> shared $row_count </strong></span> $fileText..</h5>".
							"<span class='text-danger notification-user text-capitalize'>Folder Name: <p class='d-inline'>".folder_rename($row['folder_name'],"to")."</p></strong></span></br>";
			}
			
		if ($row['custom_fname'] !== ' ' || $row['root_fname'] !== ' ') {	
		   $output .= "
				<a class='d-block' href='rmsystems.php?shared&&id=".$row['file_id']."&&foldername=".$row['root_fname']."&&email=".$row['gdrive_api_email']."&&customfname=".$row['custom_fname']."'>   
					<li>
						<div class='media'>
							<div class='media-body'>
								$td_e
								<span class='notification-time font-weight-bold text-custom font-italic'>".time_elapsed_string($full_date)."</span> </br></p>  				
							</div>
						</div>
				   </li>
				</a>	  
			   ";
		}
		else {
			 $output .= "
				<a href='rmsystems.php?shared&&id=".$row['file_id']."&&foldername=".$row['folder_name']."&&email=".$row['gdrive_api_email']."' class='d-block'>
					<li>
						<div class='media'>
							<div class='media-body'>
									$td_e
									<span class='notification-time font-weight-bold text-custom font-italic'>".time_elapsed_string($full_date)."</span> </br></p>  
							</div>
						</div>
					</li>
				</a>		
			   ";
		}

 }
}
else{
	
     $output .= "
     <a class='d-block' href='rmsystems.php'><li>No New Shared File</li></a>";
}

//Display noti variable $output end

//Output notification by seting %output notification & unseen_notification  START
$status_query = "SELECT * FROM `rm_system_notify` WHERE `to_user` LIKE '$user_code' and `permit_owner` = 'N' AND `notify_status` = 0";
$result_query = $myquery->query($status_query);
$count = mysqli_num_rows($result_query);
$data = array(
    'notification' => $output,
    'unseen_notification'  => $count
);

echo json_encode($data);
//Output notification by seting %output notification & unseen_notification	END

}

//function for time ago...
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

?>