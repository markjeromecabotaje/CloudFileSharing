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
		$found_DB = $db_search['branch_name'];
		$cur_email = $_SESSION['json_email'];
		@$cnt = count($found_DB);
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

function date_convert_full($time) {
		date_default_timezone_set('asia/Taipei');
		$source = strtotime($time); 
		return date('m-d-Y h:i A', $source);
}

function folder_from_rename($foldername){
	
		if (stripos($foldername, "fromCollection") !== FALSE) {
			return "Collection";
		}
		elseif (stripos($foldername, "fromMarketing") !== FALSE) {
				return "Marketing";
		}
		elseif (stripos($foldername, "fromAudit") !== FALSE) {
				return "Audit";
		}
		elseif (stripos($foldername, "fromAngelesCity") !== FALSE) {
				return "Angeles City";
		}
		elseif (stripos($foldername, "fromAlabang") !== FALSE) {
				return "Alabang";
		}
		elseif (stripos($foldername, "fromAccounting") !== FALSE) {
				return "Accounting";
		}
		elseif (stripos($foldername, "fromOperation") !== FALSE) {
				return "Operation";
		}
		elseif (stripos($foldername, "fromTreasury") !== FALSE) {
				return "Treasury";
		}
		elseif (stripos($foldername, "fromVerification") !== FALSE) {
				return "Verification";
		}
		elseif (stripos($foldername, "fromBagongSilang") !== FALSE) {
				return "BagongSilang";
		}
		elseif (stripos($foldername, "fromBagumbong") !== FALSE) {
				return "Bagumbong";
		}
		elseif (stripos($foldername, "fromBalagtas") !== FALSE) {
				return "Balagtas";
		}
		elseif (stripos($foldername, "fromBaliuag") !== FALSE) {
				return "Baliuag";
		}
		elseif (stripos($foldername, "fromCabuyao") !== FALSE) {
				return "Cabuyao";
		}
		elseif (stripos($foldername, "fromCalamba") !== FALSE) {
				return "Calamba";
		}
		elseif (stripos($foldername, "fromCanlubang") !== FALSE) {
				return "Canlubang";
		}
		elseif (stripos($foldername, "fromsanjuan") !== FALSE) {
				return "San Juan";
		}
		
		//---
		
		elseif (stripos($foldername, "fromTimelogs") !== FALSE) {
				return "Timelogs";
		}
		elseif (stripos($foldername, "fromTraining") !== FALSE) {
				return "Training";
		}
		elseif (stripos($foldername, "fromApalit") !== FALSE) {
				return "Apalit";
		}
		elseif (stripos($foldername, "fromBinan") !== FALSE) {
				return "Binan";
		}
		elseif (stripos($foldername, "fromCamarin") !== FALSE) {
				return "Camarin";
		}
		elseif (stripos($foldername, "fromCentralMarket") !== FALSE) {
				return "Central Market";
		}
		elseif (stripos($foldername, "fromCogeo") !== FALSE) {
				return "Cogeo";
		}
		elseif (stripos($foldername, "fromCommonwealth") !== FALSE) {
				return "Commonwealth";
		}
		elseif (stripos($foldername, "fromConcepcion") !== FALSE) {
				return "Concepcion";
		}
		elseif (stripos($foldername, "fromDasma") !== FALSE) {
				return "Dasma";
		}
		elseif (stripos($foldername, "fromDeparo") !== FALSE) {
				return "Deparo";
		}
		elseif (stripos($foldername, "fromKiko") !== FALSE) {
				return "Kiko";
		}
		elseif (stripos($foldername, "fromjprizal") !== FALSE) {
				return "JP Rizal";
		}
		
		//---
		
		elseif (stripos($foldername, "fromLagro") !== FALSE) {
				return "Lagro";
		}
		elseif (stripos($foldername, "fromMalaria") !== FALSE) {
				return "Malaria";
		}
		elseif (stripos($foldername, "fromMandaluyong") !== FALSE) {
				return "Mandaluyong";
		}
		elseif (stripos($foldername, "fromMarikina") !== FALSE) {
				return "Marikina";
		}
		elseif (stripos($foldername, "fromMasinag") !== FALSE) {
				return "Masinag";
		}
		elseif (stripos($foldername, "fromMontalban") !== FALSE) {
				return "Montalban";
		}
		elseif (stripos($foldername, "fromMunoz") !== FALSE) {
				return "Munoz";
		}
		elseif (stripos($foldername, "fromMuzon") !== FALSE) {
				return "Muzon";
		}
		elseif (stripos($foldername, "fromPaliparan") !== FALSE) {
				return "Paliparan";
		}
		elseif (stripos($foldername, "fromParang") !== FALSE) {
				return "Parang";
		}
		elseif (stripos($foldername, "fromPasay") !== FALSE) {
				return "Pasay";
		}
		elseif (stripos($foldername, "fromPhilcoa") !== FALSE) {
				return "Philcoa";
		}
		elseif (stripos($foldername, "fromProject4") !== FALSE) {
				return "Project4";
		}
		elseif (stripos($foldername, "fromPunta") !== FALSE) {
				return "Punta";
		}
		elseif (stripos($foldername, "fromRosario") !== FALSE) {
				return "Rosario";
		}
		elseif (stripos($foldername, "fromSangandaan") !== FALSE) {
				return "Sangandaan";
		}
		elseif (stripos($foldername, "fromSanMateo") !== FALSE) {
				return "San Mateo";
		}
		elseif (stripos($foldername, "fromSanPedro") !== FALSE) {
				return "San Pedro";
		}
		elseif (stripos($foldername, "fromSapangpalay") !== FALSE) {
				return "Sapangpalay";
		}
		elseif (stripos($foldername, "fromStaMaria") !== FALSE) {
				return "Sta. Maria";
		}
		elseif (stripos($foldername, "fromStaRosa") !== FALSE) {
				return "Sta. Rosa";
		}
		elseif (stripos($foldername, "fromSucat") !== FALSE) {
				return "Sucat";
		}
		elseif (stripos($foldername, "fromTanauan") !== FALSE) {
				return "Tanauan";
		}
		elseif (stripos($foldername, "fromTandangSora") !== FALSE) {
				return "Tandang Sora";
		}
		elseif (stripos($foldername, "fromTungko") !== FALSE) {
				return "Tungko";
		}
		elseif (stripos($foldername, "fromAntipolo") !== FALSE) {
				return "Antipolo";
		}
		
		//---
		
		elseif (stripos($foldername, "fromAngelesCity") !== FALSE) {
				return "Angeles City";
		}
		elseif (stripos($foldername, "fromAngono") !== FALSE) {
				return "Angono";
		}
		elseif (stripos($foldername, "fromBaclaran") !== FALSE) {
				return "Baclaran";
		}
		elseif (stripos($foldername, "fromBanaue") !== FALSE) {
				return "Banaue";
		}
		elseif (stripos($foldername, "fromBatangas") !== FALSE) {
				return "Batangas";
		}
		elseif (stripos($foldername, "fromBauan") !== FALSE) {
				return "Bauan";
		}
		elseif (stripos($foldername, "fromBicutan") !== FALSE) {
				return "Bicutan";
		}
		elseif (stripos($foldername, "fromBlumentritt") !== FALSE) {
				return "Blumentritt";
		}
		elseif (stripos($foldername, "fromCainta") !== FALSE) {
				return "Cainta";
		}
		elseif (stripos($foldername, "fromCandelaria") !== FALSE) {
				return "Candelaria";
		}
		elseif (stripos($foldername, "fromCaviteCity") !== FALSE) {
				return "Cavite City";
		}
		elseif (stripos($foldername, "fromCubao") !== FALSE) {
				return "Cubao";
		}
		elseif (stripos($foldername, "fromDau") !== FALSE) {
				return "Dau";
		}
		elseif (stripos($foldername, "fromGagalangin") !== FALSE) {
				return "Gagalangin";
		}
		elseif (stripos($foldername, "fromGenty") !== FALSE) {
				return "Genty";
		}
		elseif (stripos($foldername, "fromGMA") !== FALSE) {
				return "GMA";
		}
		elseif (stripos($foldername, "fromHuerta") !== FALSE) {
				return "Huerta";
		}
		elseif (stripos($foldername, "fromImus") !== FALSE) {
				return "Imus";
		}
		elseif (stripos($foldername, "fromLasPinas") !== FALSE) {
				return "Las PiÑas";
		}
		elseif (stripos($foldername, "fromLipa") !== FALSE) {
				return "Lipa";
		}
		elseif (stripos($foldername, "fromLitex") !== FALSE) {
				return "Litex";
		}
		elseif (stripos($foldername, "fromMakati") !== FALSE) {
				return "Makati";
		}
		elseif (stripos($foldername, "fromMalabon") !== FALSE) {
				return "Malabon";
		}
		elseif (stripos($foldername, "fromMalolos") !== FALSE) {
				return "Malolos";
		}
		
		
		//---
		
		
		elseif (stripos($foldername, "fromManagement") !== FALSE) {
				return "Management";
		}
		elseif (stripos($foldername, "fromMarilao") !== FALSE) {
				return "Marilao";
		}
		elseif (stripos($foldername, "fromMeycauayan") !== FALSE) {
				return "Meycauayan";
		}
		elseif (stripos($foldername, "fromMonumento") !== FALSE) {
				return "Monumento";
		}
		elseif (stripos($foldername, "fromNavotas") !== FALSE) {
				return "Navotas";
		}
		elseif (stripos($foldername, "fromNovaliches") !== FALSE) {
				return "Novaliches";
		}
		elseif (stripos($foldername, "fromOlongapo") !== FALSE) {
				return "Olongapo";
		}
		elseif (stripos($foldername, "fromPaco") !== FALSE) {
				return "Paco";
		}
		elseif (stripos($foldername, "fromPampanga") !== FALSE) {
				return "Pampanga";
		}
		elseif (stripos($foldername, "fromPasig") !== FALSE) {
				return "Pasig";
		}
		elseif (stripos($foldername, "fromPasodeblas") !== FALSE) {
				return "Pasodeblas";
		}
		elseif (stripos($foldername, "fromPritil") !== FALSE) {
				return "Pritil";
		}
		elseif (stripos($foldername, "fromPulilan") !== FALSE) {
				return "Pulilan";
		}
		elseif (stripos($foldername, "fromPutatan") !== FALSE) {
				return "Putatan";
		}
		elseif (stripos($foldername, "fromSampaloc") !== FALSE) {
				return "Sampaloc";
		}
		elseif (stripos($foldername, "fromSanDionisio") !== FALSE) {
				return "San Dionisio";
		}
		elseif (stripos($foldername, "fromSanPablo") !== FALSE) {
				return "San Pablo";
		}
		elseif (stripos($foldername, "fromSauyo") !== FALSE) {
				return "Sauyo";
		}
		elseif (stripos($foldername, "fromSiena") !== FALSE) {
				return "Siena";
		}
		elseif (stripos($foldername, "fromSignal") !== FALSE) {
				return "Signal";
		}
		elseif (stripos($foldername, "fromSilang") !== FALSE) {
				return "Silang";
		}
		elseif (stripos($foldername, "fromSouth") !== FALSE) {
				return "South";
		}
		elseif (stripos($foldername, "fromstamesa") !== FALSE) {
				return "Sta. Mesa";
		}
		elseif (stripos($foldername, "fromTaguig") !== FALSE) {
				return "Taguig";
		}
		
		
		elseif (stripos($foldername, "fromTanza") !== FALSE) {
				return "Tanza";
		}
		elseif (stripos($foldername, "fromTaytay") !== FALSE) {
				return "Taytay";
		}
		elseif (stripos($foldername, "fromTinajeros") !== FALSE) {
				return "Tinajeros";
		}
		elseif (stripos($foldername, "fromValenzuela") !== FALSE) {
				return "Valenzuela";
		}
		elseif (stripos($foldername, "fromZapote") !== FALSE) {
				return "Zapote";
		}
		
	else {
			return $foldername;
		}
	
}

function folder_to_rename($foldername){
	
		if (stripos($foldername, "toCollection") !== FALSE) {				
				return "Collection";	
		}		
		elseif (stripos($foldername, "toMarketing") !== FALSE) {		
				return "Marketing";
		}
		elseif (stripos($foldername, "toAntipolo") !== FALSE) {		
				return "Antipolo";
		}
		elseif (stripos($foldername, "toAudit") !== FALSE) {
				return "Audit";
		}
		elseif (stripos($foldername, "toAngelesCity") !== FALSE) {
				return "Angeles City";
		}		
		elseif (stripos($foldername, "toAlabang") !== FALSE) {
				return "Alabang";
		}	
		elseif (stripos($foldername, "toAccounting") !== FALSE) {		
				return "Accounting";
		}		
		elseif (stripos($foldername, "toOperation") !== FALSE) {		
				return "Operation";
		}		
		elseif (stripos($foldername, "toTreasury") !== FALSE) {		
				return "Treasury";
		}		
		elseif (stripos($foldername, "toVerification") !== FALSE) {		
				return "Verification";
		}		
		elseif (stripos($foldername, "toBagongSilang") !== FALSE) {		
				return "Bagong Silang";
		}		
		elseif (stripos($foldername, "toBagumbong") !== FALSE) {		
				return "Bagumbong";
		}		
		elseif (stripos($foldername, "toBalagtas") !== FALSE) {		
				return "Balagtas";
		}		
		elseif (stripos($foldername, "toBaliuag") !== FALSE) {		
				return "Baliuag";
		}		
		elseif (stripos($foldername, "toCabuyao") !== FALSE) {		
				return "Cabuyao";
		}		
		elseif (stripos($foldername, "toCalamba") !== FALSE) {		
				return "Calamba";
		}		
		elseif (stripos($foldername, "toCanlubang") !== FALSE) {		
				return "Canlubang";
		}		
				
		//---		
				
		elseif (stripos($foldername, "toTimelogs") !== FALSE) {		
				return "Timelogs";
		}		
		elseif (stripos($foldername, "toTraining") !== FALSE) {		
				return "Training";
		}		
		elseif (stripos($foldername, "toApalit") !== FALSE) {		
				return "Apalit";
		}		
		elseif (stripos($foldername, "toBinan") !== FALSE) {		
				return "Binan";
		}		
		elseif (stripos($foldername, "toCamarin") !== FALSE) {		
				return "Camarin";
		}		
		elseif (stripos($foldername, "toCentralMarket") !== FALSE) {		
				return "Central Market";
		}		
		elseif (stripos($foldername, "toCogeo") !== FALSE) {		
				return "Cogeo";
		}		
		elseif (stripos($foldername, "toCommonwealth") !== FALSE) {		
				return "Commonwealth";
		}		
		elseif (stripos($foldername, "toConcepcion") !== FALSE) {		
				return "Concepcion";
		}		
		elseif (stripos($foldername, "toDasma") !== FALSE) {		
				return "Dasma";
		}		
		elseif (stripos($foldername, "toDeparo") !== FALSE) {		
				return "Deparo";
		}		
		elseif (stripos($foldername, "toKiko") !== FALSE) {		
				return "Kiko";
		}	
		elseif (stripos($foldername, "tojprizal") !== FALSE) {
				return "JP Rizal";
		}		
		elseif (stripos($foldername, "tosanjuan") !== FALSE) {
				return "San Juan";
		}		
		//---		
				
		elseif (stripos($foldername, "toLagro") !== FALSE) {		
				return "Lagro";
		}		
		elseif (stripos($foldername, "toMalaria") !== FALSE) {		
				return "Malaria";
		}		
		elseif (stripos($foldername, "toMandaluyong") !== FALSE) {		
				return "Mandaluyong";
		}		
		elseif (stripos($foldername, "toMarikina") !== FALSE) {		
				return "Marikina";
		}		
		elseif (stripos($foldername, "toMasinag") !== FALSE) {		
				return "Masinag";
		}		
		elseif (stripos($foldername, "toMontalban") !== FALSE) {		
				return "Montalban";
		}		
		elseif (stripos($foldername, "toMunoz") !== FALSE) {		
				return "Munoz";
		}		
		elseif (stripos($foldername, "toMuzon") !== FALSE) {		
				return "Muzon";
		}		
		elseif (stripos($foldername, "toPaliparan") !== FALSE) {		
				return "Paliparan";
		}		
		elseif (stripos($foldername, "toPasay") !== FALSE) {		
				return "Pasay";
		}		
		elseif (stripos($foldername, "toPhilcoa") !== FALSE) {		
				return "Philcoa";
		}		
		elseif (stripos($foldername, "toProject4") !== FALSE) {		
				return "Project 4";
		}		
		elseif (stripos($foldername, "toPunta") !== FALSE) {		
				return "Punta";
		}		
		elseif (stripos($foldername, "toRosario") !== FALSE) {		
				return "Rosario";
		}		
		elseif (stripos($foldername, "toSanMateo") !== FALSE) {		
				return "San Mateo";
		}		
		elseif (stripos($foldername, "toSanPedro") !== FALSE) {		
				return "San Pedro";
		}		
		elseif (stripos($foldername, "toSapangpalay") !== FALSE) {		
				return "Sapangpalay";
		}		
		elseif (stripos($foldername, "toStaMaria") !== FALSE) {		
				return "Sta Maria";
		}		
		elseif (stripos($foldername, "toStaRosa") !== FALSE) {		
				return "Sta Rosa";
		}		
		elseif (stripos($foldername, "toSucat") !== FALSE) {		
				return "Sucat";
		}		
		elseif (stripos($foldername, "toTanauan") !== FALSE) {		
				return "Tanauan";
		}		
		elseif (stripos($foldername, "toTandangSora") !== FALSE) {		
				return "Tandang Sora";
		}		
		elseif (stripos($foldername, "toTungko") !== FALSE) {		
				return "Tungko";
		}		

		//---
		
		elseif (stripos($foldername, "toAngelesCity") !== FALSE) {
				return "Angeles City";
		}
		elseif (stripos($foldername, "toAngono") !== FALSE) {
				return "Angono";
		}
		elseif (stripos($foldername, "toBaclaran") !== FALSE) {
				return "Baclaran";
		}
		elseif (stripos($foldername, "toBanaue") !== FALSE) {
				return "Banaue";
		}
		elseif (stripos($foldername, "toBatangas") !== FALSE) {
				return "Batangas";
		}
		elseif (stripos($foldername, "toBauan") !== FALSE) {
				return "Bauan";
		}
		elseif (stripos($foldername, "toBicutan") !== FALSE) {
				return "Bicutan";
		}
		elseif (stripos($foldername, "toBlumentritt") !== FALSE) {
				return "Blumentritt";
		}
		elseif (stripos($foldername, "toCainta") !== FALSE) {
				return "Cainta";
		}
		elseif (stripos($foldername, "toCandelaria") !== FALSE) {
				return "Candelaria";
		}
		elseif (stripos($foldername, "toCaviteCity") !== FALSE) {
				return "Cavite City";
		}
		elseif (stripos($foldername, "toCubao") !== FALSE) {
				return "Cubao";
		}
		elseif (stripos($foldername, "toDau") !== FALSE) {
				return "Dau";
		}
		elseif (stripos($foldername, "toGagalangin") !== FALSE) {
				return "Gagalangin";
		}
		elseif (stripos($foldername, "toGenty") !== FALSE) {
				return "Genty";
		}
		elseif (stripos($foldername, "toGMA") !== FALSE) {
				return "GMA";
		}
		elseif (stripos($foldername, "toHuerta") !== FALSE) {
				return "Huerta";
		}
		elseif (stripos($foldername, "toImus") !== FALSE) {
				return "Imus";
		}
		elseif (stripos($foldername, "toLasPinas") !== FALSE) {
				return "Las PiÑas";
		}
		elseif (stripos($foldername, "toLipa") !== FALSE) {
				return "Lipa";
		}
		elseif (stripos($foldername, "toLitex") !== FALSE) {
				return "Litex";
		}
		elseif (stripos($foldername, "toMakati") !== FALSE) {
				return "Makati";
		}
		elseif (stripos($foldername, "toMalabon") !== FALSE) {
				return "Malabon";
		}
		elseif (stripos($foldername, "toMalolos") !== FALSE) {
				return "Malolos";
		}
		
		
		//---
		
		
		elseif (stripos($foldername, "toManagement") !== FALSE) {
				return "Management";
		}
		elseif (stripos($foldername, "toMarilao") !== FALSE) {
				return "Marilao";
		}
		elseif (stripos($foldername, "toMeycauayan") !== FALSE) {
				return "Meycauayan";
		}
		elseif (stripos($foldername, "toMonumento") !== FALSE) {
				return "Monumento";
		}
		elseif (stripos($foldername, "toNavotas") !== FALSE) {
				return "Navotas";
		}
		elseif (stripos($foldername, "toNovaliches") !== FALSE) {
				return "Novaliches";
		}
		elseif (stripos($foldername, "toOlongapo") !== FALSE) {
				return "Olongapo";
		}
		elseif (stripos($foldername, "toPaco") !== FALSE) {
				return "Paco";
		}
		elseif (stripos($foldername, "toParang") !== FALSE) {
				return "Parang";
		}
		elseif (stripos($foldername, "toPampanga") !== FALSE) {
				return "Pampanga";
		}
		elseif (stripos($foldername, "toPasig") !== FALSE) {
				return "Pasig";
		}
		elseif (stripos($foldername, "toPasodeblas") !== FALSE) {
				return "Pasodeblas";
		}
		elseif (stripos($foldername, "toPritil") !== FALSE) {
				return "Pritil";
		}
		elseif (stripos($foldername, "toPulilan") !== FALSE) {
				return "Pulilan";
		}
		elseif (stripos($foldername, "toPutatan") !== FALSE) {
				return "Putatan";
		}
		elseif (stripos($foldername, "toSampaloc") !== FALSE) {
				return "Sampaloc";
		}
		elseif (stripos($foldername, "toSangandaan") !== FALSE) {
				return "Sangandaan";
		}
		elseif (stripos($foldername, "toSanDionisio") !== FALSE) {
				return "San Dionisio";
		}
		elseif (stripos($foldername, "toSanPablo") !== FALSE) {
				return "San Pablo";
		}
		elseif (stripos($foldername, "toSauyo") !== FALSE) {
				return "Sauyo";
		}
		elseif (stripos($foldername, "toSiena") !== FALSE) {
				return "Siena";
		}
		elseif (stripos($foldername, "toSignal") !== FALSE) {
				return "Signal";
		}
		elseif (stripos($foldername, "toSilang") !== FALSE) {
				return "Silang";
		}
		elseif (stripos($foldername, "toSouth") !== FALSE) {
				return "South";
		}
		elseif (stripos($foldername, "tostamesa") !== FALSE) {
				return "Sta. Mesa";
		}
		elseif (stripos($foldername, "toTaguig") !== FALSE) {
				return "Taguig";
		}
		
		
		elseif (stripos($foldername, "toTanza") !== FALSE) {
				return "Tanza";
		}
		elseif (stripos($foldername, "toTaytay") !== FALSE) {
				return "Taytay";
		}
		elseif (stripos($foldername, "toTinajeros") !== FALSE) {
				return "Tinajeros";
		}
		elseif (stripos($foldername, "toValenzuela") !== FALSE) {
				return "Valenzuela";
		}
		elseif (stripos($foldername, "toZapote") !== FALSE) {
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