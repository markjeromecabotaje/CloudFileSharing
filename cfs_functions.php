<?php

function format_Bytes($bytes) {
				
			if ($bytes > 0) {
				$i = floor(log($bytes) / log(1024));
				$sizes = array('B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');
				return sprintf('%.02F', round($bytes / pow(1024, $i),1)) * 1 . ' ' . @$sizes[$i];
			} else {
				return 0;
			}
		}
function retrieve_name($api_email) {
	
		include 'conndb.php';	
		@session_start();
		
		$db_search = $myquery->query("SELECT * FROM `rm_system_users` T1 
		LEFT JOIN `rm_system_driveinfo` T2 ON T1.drive_id=T2.drive_id 
		LEFT JOIN `rm_system_branch` T3 ON T2.branch = T3.branch_id
		WHERE `gdrive_api_email` = '$api_email'  ")->fetch_assoc();
		@$found_DB = $db_search['branch_name'];
		$cur_email = $_SESSION['json_email'];
		/* @$cnt = count((array)$found_DB);  */
		@$cnt = count((array)$found_DB); 
		 if($api_email == $cur_email ) {
				return "Me";
		 }
		 elseif($cnt == 0) {
				return $api_email;
		 }
		 else {
			 return $found_DB;
		 }
			
}

function retrieve_userdata($id,$details = "full_name",$whereColumn = "users_num",$table = "rm_system_users") {
	
		include 'conndb.php';	
		@session_start();
		
		$db_search2 = $myquery->query("SELECT * FROM `".$table."` t1
										WHERE t1.`$whereColumn` = '".$id."'")->fetch_assoc();
		
		$foundDB = @$db_search2[$details];

		
		 return $foundDB;
			
}


function retrieve_gdrive_branchname($gdriveEmail) {
	
		include 'conndb.php';	
		@session_start();
		
		$db_search2 = $myquery->query("SELECT * FROM `rm_system_driveinfo` t1 
										left join rm_system_users t2 on t1.user_id = t2.users_num 
										left join rm_system_branch t3 on t2.branch = t3.branch_id 
										where t1.gdrive_api_email = '".$gdriveEmail."'")->fetch_assoc();
		
		$foundDB = @$db_search2["branch_name"];

		
		 return $foundDB;
			
}

function retrieve_driveinfo($id,$details = "full_name",$whereColumn = "users_num") {
	
		include 'conndb.php';	
		@session_start();
		
		$db_search2 = $myquery->query("SELECT * FROM `rm_system_driveinfo` t1
										WHERE t1.`$whereColumn` = '".$id."'")->fetch_assoc();
		
		$foundDB = @$db_search2[$details];

		
		 return $foundDB;
			
}

function retrieve_branch($id,$details = "branch_name",$whereColumn = "branch_id") {
	
		include 'conndb.php';	
		@session_start();
		
		$db_search2 = $myquery->query("SELECT * FROM `rm_system_branch` t1
										WHERE t1.`$whereColumn` = '".$id."'")->fetch_assoc();
		
		$foundDB = @$db_search2[$details];

		
		 return $foundDB;
			
}


function google_drive_logs($_email) {
	
		include 'conndb.php';	
		@session_start();
		
		$data = array();
		
	
		
			
}

function date_convert_full($time) {
		date_default_timezone_set('asia/Taipei');
		$source = strtotime($time); 
		return date('m-d-Y h:i A', $source);
}

function downloadFile( $file_id, $name ){
	
		include 'conndb.php';
		require __DIR__ . '/gdrive/vendor/autoload.php';

		$client = new Google_Client();
		$client->setApplicationName('Google Drive API PHP Quickstart');
		$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
		//('gdrive/json/'.$_SESSION['json'] .'.json');
		$client->setScopes(Google_Service_Drive::DRIVE);
		$client->setSubject($_SESSION['json_email']);
		//($_SESSION['json_email']);
		$client->setAccessType('offline');
									
		$service = new Google_Service_Drive($GLOBALS['client']);
		
            $info = $service->files->get( $file_id, array("alt" => "media") );
        
            $path = 'drive-views/downloads/'.$name;
            
            $outHandle = fopen( $path , "a+");

            while ( ! $info->getBody()->eof()) {
                fwrite( $outHandle, $info->getBody()->read(1024) );
            }

            fclose($outHandle);
            
            return redirect('downloads/'.$name);
       
    }

function folder_rename2($type,$foldername){
	include 'conndb.php';	
		@session_start();
		//foldername is fromtreasurytoalabang
		//type is from
		
		$trim2 = str_replace('fromtreasuryto', '', $foldername);
		
		$db_search = $myquery->query("SELECT * FROM `rm_system_branch` where branch_name LIKE '%$trim2 %' OR branch_name LIKE '$trim2%' ORDER BY `branch_num` ASC")->fetch_assoc();
		$found_DB = $db_search['branch_name'];
		$trim = str_replace(' ', '', $found_DB);
		$final = $type . $trim;
	
		if(stripos($foldername, $final) !== FALSE) {
			$name = $found_DB;
		}
		else {
			$name = $foldername;
		}
		return $trim2;
		 
}


function folder_rename($foldername,$text){
	if (stripos($foldername, $text."Collection") !== FALSE) {
			return "Collection";
		}
		elseif (stripos($foldername, $text."Marketing") !== FALSE) {
				return "Marketing";
		}
		elseif (stripos($foldername, $text."ALL Branch") !== FALSE) {
				return "ALL Branch";
		}
		elseif (stripos($foldername, $text."Audit") !== FALSE) {
				return "Audit";
		}
		elseif (stripos($foldername, $text."AngelesCity") !== FALSE) {
				return "Angeles City";
		}
		elseif (stripos($foldername, $text."Alabang") !== FALSE) {
				return "Alabang";
		}
		elseif (stripos($foldername, $text."Accounting") !== FALSE) {
				return "Accounting";
		}
		elseif (stripos($foldername, $text."Operation") !== FALSE) {
				return "Operation";
		}
		elseif (stripos($foldername, $text."Treasury") !== FALSE) {
				return "Treasury";
		}
		elseif (stripos($foldername, $text."Verification") !== FALSE) {
				return "Verification";
		}
		elseif (stripos($foldername, $text."BagongSilang") !== FALSE) {
				return "BagongSilang";
		}
		elseif (stripos($foldername, $text."Bagumbong") !== FALSE) {
				return "Bagumbong";
		}
		elseif (stripos($foldername, $text."Balagtas") !== FALSE) {
				return "Balagtas";
		}
		elseif (stripos($foldername, $text."Baliuag") !== FALSE) {
				return "Baliuag";   
		}                           
		elseif (stripos($foldername, $text."Cabuyao") !== FALSE) {
				return "Cabuyao";    
		}                            
		elseif (stripos($foldername, $text."Calamba") !== FALSE) {
				return "Calamba";  
		}                          
		elseif (stripos($foldername, $text."Canlubang") !== FALSE) {
				return "Canlubang";
		}
		
		//---
		
		elseif (stripos($foldername, $text."Timelogs") !== FALSE) {
				return "Timelogs";   
		}                            
		elseif (stripos($foldername, $text."Training") !== FALSE) {
				return "Training";  
		}                           
		elseif (stripos($foldername, $text."Apalit") !== FALSE) {
				return "Apalit";
		}
	/* 	elseif (stripos($foldername, "Binan") !== FALSE) {
				return "Binan";
		} */
		elseif ($foldername == $text."Binan") {
				return "Binan";
		} 
		elseif (stripos($foldername, $text."cabanatuan") !== FALSE ) {
				return "Cabanatuan";
		} 
		elseif (stripos($foldername, $text."balanga") !== FALSE ) {
				return "Balanga";
		} 
		elseif (stripos($foldername, $text."jprizal") !== FALSE ) {
				return "JP Rizal";                              
		}                                                       
		elseif (stripos($foldername, $text."parang") !== FALSE  ) {
				return "Parang";                                
		}                                                       
		elseif (stripos($foldername, $text."sanjuan") !== FALSE) {
				return "San Juan";
		} 
		elseif (stripos($foldername, $text."Binangonan") !== FALSE) {
				return "Binangonan";
		}
		elseif (stripos($foldername, $text."Camarin") !== FALSE) {
				return "Camarin";
		}
		elseif (stripos($foldername, $text."CentralMarket") !== FALSE) {
				return "Quiapo";
		}
		elseif (stripos($foldername, $text."Cogeo") !== FALSE) {
				return "Cogeo";
		}
		elseif (stripos($foldername, $text."Commonwealth") !== FALSE) {
				return "Commonwealth";
		}
		elseif (stripos($foldername, $text."Concepcion") !== FALSE) {
				return "Concepcion";
		}
		elseif (stripos($foldername, $text."Dasma") !== FALSE) {
				return "Dasma";
		}
		elseif (stripos($foldername, $text."Deparo") !== FALSE) {
				return "Deparo";
		}
		elseif (stripos($foldername, $text."Kiko") !== FALSE) {
				return "Kiko";
		}
		
		//---
		
		elseif (stripos($foldername, $text."Lagro") !== FALSE) {
				return "Lagro";      
		}                            
		elseif (stripos($foldername, $text."Malaria") !== FALSE) {
				return "Malaria";   
		}                           
		elseif (stripos($foldername, $text."Mandaluyong") !== FALSE) {
				return "Boni";       
		}                            
		elseif (stripos($foldername, $text."Marikina") !== FALSE) {
				return "Marikina";   
		}                            
		elseif (stripos($foldername, $text."Masinag") !== FALSE) {
				return "Masinag";   
		}                           
		elseif (stripos($foldername, $text."Montalban") !== FALSE) {
				return "Montalban";  
		}                            
		elseif (stripos($foldername, $text."Munoz") !== FALSE) {
				return "Munoz";     
		}                           
		elseif (stripos($foldername, $text."Muzon") !== FALSE) {
				return "Muzon";     
		}                           
		elseif (stripos($foldername, $text."Paliparan") !== FALSE) {
				return "Paliparan";  
		}                            
		elseif (stripos($foldername, $text."Pasay") !== FALSE) {
				return "Malibay";   
		}                           
		elseif (stripos($foldername, $text."Philcoa") !== FALSE) {
				return "Philcoa";    
		}                            
		elseif (stripos($foldername, $text."Project4") !== FALSE) {
				return "Project4";  
		}                           
		elseif (stripos($foldername, $text."Punta") !== FALSE) {
				return "Punta";      
		}                            
		elseif (stripos($foldername, $text."Rosario") !== FALSE) {
				return "Rosario Pasig";
		}
		elseif (stripos($foldername, $text."SanMateo") !== FALSE) {
				return "San Mateo";
		}
		elseif (stripos($foldername, $text."SanPedro") !== FALSE) {
				return "San Pedro";
		}
		elseif (stripos($foldername, $text."Sapangpalay") !== FALSE) {
				return "Sapangpalay";
		}
		elseif (stripos($foldername, $text."StaMaria") !== FALSE) {
				return "Sta. Maria";
		}
		elseif (stripos($foldername, $text."StaRosa") !== FALSE) {
				return "Sta. Rosa";
		}
		elseif (stripos($foldername, $text."Sucat") !== FALSE) {
				return "Lopez";
		}
		elseif (stripos($foldername, $text."Tanauan") !== FALSE) {
				return "Tanauan";
		}
		elseif (stripos($foldername, $text."TandangSora") !== FALSE) {
				return "Tandang Sora";
		}
		elseif (stripos($foldername, $text."Tungko") !== FALSE) {
				return "Tungko";
		}
		elseif (stripos($foldername, $text."Antipolo") !== FALSE) {
				return "Antipolo";
		}
		
		//---
		
		elseif (stripos($foldername, $text."AngelesCity") !== FALSE) {
				return "Angeles City";
		}
		elseif (stripos($foldername, $text."Angono") !== FALSE) {
				return "Angono";
		}
		elseif (stripos($foldername, $text."Baclaran") !== FALSE) {
				return "Baclaran";
		}
		elseif (stripos($foldername, $text."Banaue") !== FALSE) {
				return "Banaue";
		}
		elseif (stripos($foldername, $text."Batangas") !== FALSE) {
				return "Batangas";
		}
		elseif (stripos($foldername, $text."Bauan") !== FALSE) {
				return "Bauan";
		}
		elseif (stripos($foldername, $text."Bicutan") !== FALSE) {
				return "Bicutan";
		}
		elseif (stripos($foldername, $text."Blumentritt") !== FALSE) {
				return "Blumentritt";
		}
		elseif (stripos($foldername, $text."Cainta") !== FALSE) {
				return "Cainta";
		}
		elseif (stripos($foldername, $text."Candelaria") !== FALSE) {
				return "Candelaria";
		}
		elseif (stripos($foldername, $text."CaviteCity") !== FALSE) {
				return "Rosario Cavite";
		}
		elseif (stripos($foldername, $text."Cubao") !== FALSE) {
				return "Cubao";
		}
		elseif (stripos($foldername, $text."Dau") !== FALSE) {
				return "Dau";
		}
		elseif (stripos($foldername, $text."Gagalangin") !== FALSE) {
				return "Gagalangin";
		}
		elseif (stripos($foldername, $text."Genty") !== FALSE) {
				return "Genty";
		}
		elseif (stripos($foldername, $text."GMA") !== FALSE) {
				return "Bulihan Silang";
		}
		elseif (stripos($foldername, $text."Huerta") !== FALSE) {
				return "Huerta";
		}
		elseif (stripos($foldername, $text."Imus") !== FALSE) {
				return "Imus";
		}
		elseif (stripos($foldername, $text."LasPinas") !== FALSE) {
				return "Las PiÑas";
		}
		elseif (stripos($foldername, $text."Lipa") !== FALSE) {
				return "Lipa";
		}
		elseif (stripos($foldername, $text."Litex") !== FALSE) {
				return "Litex";
		}
		elseif (stripos($foldername, $text."Makati") !== FALSE) {
				return "Guadalupe";
		}
		elseif (stripos($foldername, $text."Malabon") !== FALSE) {
				return "Malabon";
		}
		elseif (stripos($foldername, $text."Malolos") !== FALSE) {
				return "Malolos";
		}
		
		
		//---
		
		
		elseif (stripos($foldername, $text."Management") !== FALSE) {
				return "Management";
		}
		elseif (stripos($foldername, $text."Marilao") !== FALSE) {
				return "Marilao";
		}
		elseif (stripos($foldername, $text."Meycauayan") !== FALSE) {
				return "Meycauayan";
		}
		elseif (stripos($foldername, $text."Monumento") !== FALSE) {
				return "Monumento";
		}
		elseif (stripos($foldername, $text."Navotas") !== FALSE) {
				return "Navotas";
		}
		elseif (stripos($foldername, $text."Novaliches") !== FALSE) {
				return "Novaliches";
		}
		elseif (stripos($foldername, $text."Olongapo") !== FALSE) {
				return "Olongapo";
		}
		elseif (stripos($foldername, $text."Paco") !== FALSE) {
				return "Paco";
		}
		elseif (stripos($foldername, $text."Pampanga") !== FALSE) {
				return "San Fernando";
		}
		elseif (stripos($foldername, $text."Pasig") !== FALSE) {
				return "Pasig";
		}
		elseif (stripos($foldername, $text."Pasodeblas") !== FALSE) {
				return "Pasodeblas";
		}
		elseif (stripos($foldername, $text."Pritil") !== FALSE) {
				return "Pritil";
		}
		elseif (stripos($foldername, $text."Pulilan") !== FALSE) {
				return "Pulilan";
		}
		elseif (stripos($foldername, $text."Putatan") !== FALSE) {
				return "Putatan";
		}
		elseif (stripos($foldername, $text."Sampaloc") !== FALSE) {
				return "Trabajo";
		}
		elseif (stripos($foldername, $text."SanDionisio") !== FALSE) {
				return "San Dionisio";
		}
		elseif (stripos($foldername, $text."Sangandaan") !== FALSE) {
				return "Sangandaan";
		}
		elseif (stripos($foldername, $text."SanPablo") !== FALSE) {
				return "San Pablo";
		}
		elseif (stripos($foldername, $text."Sauyo") !== FALSE) {
				return "Sauyo";
		}
		elseif (stripos($foldername, $text."Siena") !== FALSE) {
				return "Siena";
		}
		elseif (stripos($foldername, $text."Signal") !== FALSE) {
				return "Signal";
		}
		elseif (stripos($foldername, $text."Silang") !== FALSE) {
				return "Silang";
		}
		elseif (stripos($foldername, $text."South") !== FALSE) {
				return "South";
		}
		elseif (stripos($foldername, $text."stamesa") !== FALSE) {
				return "Sta. Mesa";
		}
		elseif (stripos($foldername, $text."Taguig") !== FALSE) {
				return "Taguig";
		}
		
		
		elseif (stripos($foldername, $text."Tanza") !== FALSE) {
				return "Tanza";
		}
		elseif (stripos($foldername, $text."Taytay") !== FALSE) {
				return "Taytay";
		}
		elseif (stripos($foldername, $text."Tinajeros") !== FALSE) {
				return "Tinajeros";
		}
		elseif (stripos($foldername, $text."Valenzuela") !== FALSE) {
				return "Karuhatan";
		}
		elseif (stripos($foldername, $text."Zapote") !== FALSE) {
				return "Zapote";
		}
		
		else {
			return $foldername;
		}
}


function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}




	
?>