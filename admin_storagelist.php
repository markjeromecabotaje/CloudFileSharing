<?php 

$select = "";
if(isset($_GET["user_id"])){
	$select = $_GET["user_id"];
}
?>

<div class="row">
	<div class="col-lg-5">
		<div class="card">
			<div class="card-block">
				<h4 class="sub-title">STORAGE LIST</h4>
				<form action="rmsystems.php?admin_storagelist" method="GET">
					<div class="form-group row">
						<label class="col-sm-5 col-form-label">Search Branch : </label>
						<div class="col-sm-7">
							<select type="text" class="form-control search_brand_admin_storage"  placeholder="Select Drive"  required />
								<option value=''>Please Select Drive </option>
								<?php $api_select = $myquery->query("Select * From `rm_system_users` T1 ORDER BY T1.full_name ASC");
									while($row_json = $api_select->fetch_assoc()){	
								?>
									<option <?php if($row_json["users_num"] == $select) { echo "selected"; } ?> value='<?php echo $row_json['users_num'];?>'><?php echo $row_json['full_name'];?> </option>
								<?php }?>
							</select>
						</div>
					</div>
				
				</form>
			</div>
		</div>
	</div>
	<div class="col-lg-7">
		<div class="col-lg-12">
			<fieldset class="form-group border border-secondary p-3 ">
				<legend class="scheduler-border text-center"> <strong class="text-primary">How To Add New Storage</strong></legend>
					<div class="ms-5">
						<div class="row">
							<div class="col-1">	1. </div>	
							<div class="col-11 p-0">	
							
									Go to https://console.cloud.google.com/apis/api/drive/overview.
							
							</div>
							
						</div>
						<div class="row">
							<div class="col-1">	2. </div>	
							<div class="col-11 p-0">	
							
									 Click Credentials.
							
							</div>
							
						</div>
						<div class="row">
							<div class="col-1">	3. </div>	
							<div class="col-11 p-0">	
							
									Click Service Account then Type Name & Service Account Description.
							
							</div>
							
						</div>
						<div class="row">
							<div class="col-1">	4. </div>	
							<div class="col-11 p-0">	
							
									Click Create then Cliok Done.
							
							</div>
							
						</div>
						<div class="row">
							<div class="col-1">	5. </div>	
							<div class="col-11 p-0">	
							
									Now Create API JSON Key. Click the Name of the Newly Created Service Account.
							
							</div>
							
						</div>
						<div class="row">
							<div class="col-1">	6. </div>	
							<div class="col-11 p-0">	
							
									Go to Keys then Add Key.
							
							</div>
							
						</div>

					</div>
			</fieldset>
		</div>
	</div>
</div>


<?php if(isset($_GET["user_id"])) {
	
	$getID = $_GET["user_id"];
?>

<div class="row">
	<div class="col-lg-6">
		<div class="card">
			<div class="card-block">
				<h4 class="sub-title"><?php echo retrieve_userdata($getID,'full_name');?></h4>
		
						<form role="form" id="add-storage-form" data-id="<?php echo $getID; ?>" method="post">
							<div class="form-group">
								<label for="name" class="cols-sm-2 control-label">Drive ID:</label>
								<div class="cols-sm-10">
									<div class="input-group">
										<span class="input-group-addon"><i class="icofont icofont-pixels" aria-hidden="true"></i></span>
										<input type="text" class="form-control" name="driveid" id="driveid" value="<?php echo retrieve_userdata($getID,'user_code');?>" placeholder="Drive ID">
									</div>
								</div>
							</div>
							
							<div class="form-group">
								<label for="name" class="cols-sm-2 control-label">GDrive API JSON:</label>
								<div class="cols-sm-10">
									<div class="input-group">
											<span class="input-group-addon"><i class="icofont icofont-pixels" aria-hidden="true"></i></span>
										<input type="text" class="form-control" name="gdriveAPIjson" id="gdriveAPIjson" required placeholder="GDrive API JSON">
									</div>
								</div>
							</div>
							
							<div class="form-group">
								<label for="name" class="cols-sm-2 control-label">GDrive API Email:</label>
								<div class="cols-sm-10">
									<div class="input-group">
											<span class="input-group-addon"><i class="icofont icofont-pixels" aria-hidden="true"></i></span>
										<input type="text" class="form-control" name="gdriveAPIemail" id="gdriveAPIemail" required placeholder="GDrive API Email">
									</div>
								</div>
							</div>
							
							<div class="form-group">
								<label for="name" class="cols-sm-2 control-label">GDrive Main Email:</label>
								<div class="cols-sm-10">
									<div class="input-group">
											<span class="input-group-addon"><i class="icofont icofont-pixels" aria-hidden="true"></i></span>
										<input type="text" class="form-control" name="gdriveMAINemail" id="gdriveMAINemail" value="ef-cfsv2@efcfsv2.net" placeholder="Gdrive Main Email...">
									</div>
								</div>
							</div>
							
															
							<div class="form-group ">
								<button type="submit" name="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
													Add
								</button>
							</div>
						</form>
						
			</div>
		</div>
	</div>
	
	<div class="col-lg-6">
		<div class="card p-3">
			<div class="table-responsive">
				<table class='table text-center' id="drive_info_table" style='width:100%'>
					<thead>
						<tr>
							<th style='text-align:center; width:1%; background-color:orange; color:white'>#</th>
							<th style='text-align:center;'>Default</th>
							<th style='text-align:center;'>Drive ID</th>
							<th style='text-align:center;'>GDrive API JSON</th>
							<th style='text-align:center;'>GDrive API Email</th>
							<th style='text-align:center;'>GDrive Main Email</th>
							<th style='text-align:center;'>Default</th>
						
						</tr>											
					</thead>			
				</table>
			</div>
		</div>
	</div>
</div>
<?php }?>
