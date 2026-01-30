
<?php
	include 'conndb.php';
	include 'cfs_functions.php';
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
	
			require __DIR__ . '/gdrive/vendor/autoload.php';

			$client = new Google_Client();
			$client->setApplicationName('Google Drive API PHP Quickstart');
			$client->setAuthConfig('gdrive/json/'.$_SESSION['json'].'.json');
			$client->setScopes(Google_Service_Drive::DRIVE);

 			if($_SESSION['new_storage'] == '1'){
				$client->setSubject('ef-cfsv2@efcfsv2.net');
			}else{
				$client->setSubject($_SESSION['json_email']);
			}
			
			$client->setAccessType('offline');

	
		$service = new Google_Service_Drive($GLOBALS['client']); // Please use your "$client".
		@$res = $service->about->get(['fields' => 'storageQuota']);
		$storageQuota = $res -> getStorageQuota();
		
		$usage = $storageQuota->getUsage();
		$limit = $storageQuota->getlimit();
	
		$free_storage = $limit - $usage;

?>
<li class="header-notification">
								<span style="font-size:12px">
									<strong class="text-primary">Storage:</strong> <span class="free-space"><?php echo format_Bytes($free_storage); ?> free out of <?php echo format_Bytes($limit) . '-=-=-' . $_SESSION['full_name'];  ?>
								</span></br>
							</li>
							<li class="header-notification">
								<meter value="<?php echo $usage;?>" min="0" max="<?php echo $limit;?>" title="GB">
									<div class="meter-gauge">
										<span style="width: 44.42%;">Disk Usage</span>
									</div>
									</meter> 
							</li>
