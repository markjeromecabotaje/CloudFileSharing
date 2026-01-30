<html lang="en">

<head>
    <title>RM Systems</title>

	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
	  <style>
			.filelistdown{
				display:none;
				}	
			.centertext {
				text-align: center;
			}
			
	  </style>
	
  </head>

  <body>
  
<!-- GET FILES Start Modal -->
				<div id="cv_check" class="modal fade cv_check" tabindex="-1" role="dialog">
					<div class="modal-dialog  modal-lg">
						<!-- Modal content-->
						<div class="modal-content">
						<div class="modal-header">
								<h4 class="modal-title"> CV Checking </h4>								
								<button type="button" class="close" data-dismiss="modal">&times;</button>					
						</div>
						<div class="modal-body">
						<div class="table-responsive">
							<table class='table cvcheck' style='width:100%'>
								<thead>
									<tr>
										<th style='text-align:center; color:red;'>Name</th>
										<th style='text-align:center;'>CV Number</th>
										<th style='text-align:center;'>Check Number</th>
										<th style='text-align:center;'>Amount</th>
										<th style='text-align:center;'>Remarks</th>
										<th style='text-align:center;'>Date Created</th>
										<th style='text-align:center;'>Branch</th>
										<th style='text-align:center;'>Created By</th>
										<th style='text-align:center;'>Status Branch</th>
										<th style='text-align:center;'>Status Treasury</th>
										<th style='text-align:center;'>Status Remarks</th>
									</tr>
								</thead>
								<tbody>		
							<?php $result = $myquery->query("Select * from `disbursement` LIMIT 120 ")?>
							<?php	while($row = $result->fetch_assoc()){	?>
									<tr>
										<td style='width:60%;'> <?php echo $row['name']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['cv_num']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['chk_num']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['amount']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['remarks']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['dateTime_created']; ?> </td>
										<td style='width:60%;text-align:center;'> <?php echo $row['branch']; ?> </td>                         				 
										<td style='width:60%;text-align:center;'> <?php echo $row['added_by']; ?> </td>                         				 
										<td style='width:60%;text-align:center;'> <?php echo $row['status_branch']; ?> </td>                         				 
										<td style='width:60%;text-align:center;'> <?php echo $row['status_treasury']; ?> </td>                         				 
										<td style='width:60%;text-align:center;'> <?php echo $row['status_remarks']; ?> </td>                         				 
									</tr>						
							<?php }?>
								</tbody>
							</table>										
						</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
						</div>
					</div>
				</div>				
<!-- FILES END -->
</body>

</html>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.25/sorting/file-size.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/time.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.19/sorting/datetime-moment.js"></script>

<script>
$(".cvcheck").dataTable({
   "order": [
	[ 1, 'desc' ]
	]    
});
</script>




