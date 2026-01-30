			<div class="page-header card">
										<div class="row align-items-end">
											<div class="col-lg-8">
												<div class="page-header-title">
													<i class="icofont icofont-table bg-c-blue"></i>
													<div class="d-inline">
														<h4>Submission of Timelogs</h4>
													</div>
												</div>
											</div>
										</div>
									</div>
										<div class="card">
											<div class="card-header">
												<fieldset class="form-group border border-secondary ">
														<legend class="scheduler-border text-center"> <strong class="text-primary">SEARCH FILTER</strong></legend>
														<div class="card-header row gutters-5">
														
																
																
																<div class="col-lg-4">
																		<div class="form-outline">
																			<select class="form-control form-control-sm filtero" id="dateSubtimelogs">
																				<option style="text-align:center;" disabled="" selected="" value="">By Date</option>
																			
																				<option value="today">Today			</option>
																				<option value="yesterday">Yesterday		</option>
																				<option value="custom">Custom Range   </option>
																					
																			</select>
																			<label class="form-label" for="firstName"><i class="icofont icofont-calendar"> </i>Date</label>
																		</div>
																		<div class="input-group mt-3 custom_date_range" hidden="">
																			<label class="input-group w-25">From</label>
																				<input type="date" id="fr_date_voted_or_report" class="w-100 form-control">
																		</div>
																		<div class="input-group mt-3 custom_date_range" hidden="">
																			<label class="input-group w-25">To</label>
																				<input type="date" id="to_date_voted_or_report" class="w-100 form-control">
																		</div>
																</div>
																<!--<div class="col-lg-4">
																		<div class="form-outline">
																			<input type="text" placeholder="Type File Name Here" name="searchName" class="form-control">
																			<label class="form-label" for="firstName"><i class="icofont icofont-cubes"> </i>File Name</label>
																		</div>
																</div>-->
																
																
																
														</div>
														<div class="p-1 row d-flex flex-row-reverse ">
															<div class="col-lg-3">
																<div class="form-group mb-0">
																			<button type="submit" name="submit" id="filterBtnSubtimelogs" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" >
																							FILTER</button>
																</div>
																
															</div>
															<!--<div class="col-lg-3">
																<div class="form-group mb-0">
																	<button type="button" class="w-100 btn btn-danger btn-filter-voted-or-reset"><i class="icofont icofont-history"></i>  RESET FILTER</button>
																</div>
															</div>-->
														</div>
													</fieldset>
											</div>
											<div class="card-block table-border-style p-3">
												<div class="table-responsive">
													<button type="button" name="download_btn" class="download_btn btn btn-grd-danger">
																		Clear Download Logs</button>
													<table class="table table-striped" id="subtimelogs_table" style="width:100%;">
															<thead class="thead-light">
																<tr>
																	<th style="width:1%;background-color:orange;color:white;">#</th>
																	<th style="width:5%;">Branch</th>
																	<th style="width:5%;">Submitted?</th>
																	<th style="width:5%;">Action <input type='checkbox' id='selectall_files'></input> <button type="button" name="download_btn" class="download_btn btn btn-sm btn-grd-success w-50">
																		Download </br> All Checked</button>
																	</th>
																	<th style="width:5%;">Downloaded?</th>
																</tr>
															</thead>
													
															</table>
														</div>
													</div>
											</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>  

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- All SweetAlert (Swal.Fire) -->
<?php 
	include 'sweetalert.php';
?>


<script>
$(document).ready(function() {
			
			/* var refid = <?php echo $_GET["refid"];?>; */
		function subtimelogs_table (date,from,to) {	
			$('#subtimelogs_table').dataTable({
			
				// "searching": false,
				// "bPaginate": false,
				// "bLengthChange": false,
				// "bFilter": true,
				// "bInfo": false,
				// "bAutoWidth": false,
			/* 	     rowReorder: {
            selector: 'td:nth-child(2)'
        },
				responsive: true, */
				"destroy": true,
				"paging": false,
				ajax: {
					url: "json_get_data.php?subtimelogs_table&&datefrom="+from+"&&dateto="+to+"",
					'dataSrc': ""
				},
				"columns": [
					{ "data": "num" },
					{ "data": "branch_name" },
					{ "data": "status" },
					{ "data": "fileUploaded" },
					{ "data": "downloaded" }
			

				],
				'columnDefs': [ {
					'targets': [3], // column index (start from 0)
					'orderable': false, // set orderable false for selected columns
				 }]
			});
		}
		
		subtimelogs_table();

		 $(document).on('click', '#filterBtnSubtimelogs', function(){
		
		
			var filterDateType = $('#dateSubtimelogs').val(); 
			var from = $('#fr_date_voted_or_report').val(); 
			var to = 	$('#to_date_voted_or_report').val(); 
			var customrange_select = $(".custom_date_range");
			
	/* 		var change_fr = moment(from).format('MM/DD/YYYY');
			var change_to = moment(to).format('MM/DD/YYYY'); */

				subtimelogs_table(filterDateType,from,to);
		});
	});


</script>
<script>

$('#selectall_files').click(function () {
	$('.selectedFile').prop('checked', this.checked);
	});

	$('.selectedFile').change(function () {
	  var check = ($('.selectedFile').filter(":checked").length == $('.selectedFile').length);
	  $('#selectall_files').prop("checked", check);
});


	
$(document).ready(function() {
	 $(document).on('click', '.download_btn', function(e){
		 e.preventDefault(); 
		 var link_id = [];
			$("input[name='fileLink[]']:checked").each(function(){
			  
				link_id.push(this.value);
			  	
			});
			var count1 = link_id.length;
		
		function sleep(milliseconds) {
		  var start = new Date().getTime();
		  for (var i = 0; i < 1e7; i++) {
			if ((new Date().getTime() - start) > milliseconds){
			  break;
			}
		  }
		}


		for(var i=0; i<count1; i++){
			
					var urlDownload = link_id[i];
					
					$.ajax({
					  url: "submit_download_logs.php" , 
					  data: {
							urlDownload: urlDownload  /* declare $_POST['update_id'] so you can get the pass data */
						},
					  type:'POST',
					  beforeSend: function() {

						
					  },
					success:function(data){
							console.log(data);
							$("#subtimelogs_table").DataTable().ajax.reload(null,false);
							
						
						}, 
					  error:function(data){
					
						// swal("Oops...", "Something went wrong :(", "error");
					
						error();
					  }
					});
			
					sleep(3000);

					document.location = urlDownload;
					
					sleep(5000);
					
					/*   setTimeout(function() {
						  console.log(i);
					  }, 2000); */
					  
				
			
		}
		
		
	 });
	 

});



</script>