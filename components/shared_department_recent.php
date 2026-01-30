
<div class="row">

	<div class="col-lg-5">
		<div class="card">
			<div class="card-header">
				<h4 class='p-3 rounded' style='background-color:lightsalmon; color:white;'><strong>Click the name of the branch to see their shared folders & files. </strong></h3>
			
			</div>
			<div class="card-block table-border-style p-3">
				<div class="table-responsive">
					<table class="table table-striped" id="branch_department" style="width:100%;">
                        <thead class="thead-light">
                        <tr>
                                <th style="width:5%;">Branch/Department Lists</th>
                        </tr>
                        </thead>
                        <tbody>									

                        </tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

    <!-- Recent Shared Files -->
	<div class="col-lg-7">
		<div class="card">
			<div class="p-1 card-header">
				<h4 class='p-3 rounded' style='background-color:red; color:white;'><strong>RECENT SHARED FILES... </strong></h4>
			</div>
			<div class="card-block table-border-style p-3">
				<div class="table-responsive">
					<table class="table table-striped" id="recent_sharedfiles_table" style="width:100%;">
						 <thead class="thead-light">
							<tr>
									<th class="small-txt" style="width:5%;">FILE NAME</th>
									<th class="small-txt" style="width:5%;">DOWNL. </br> /  VIEW  </th>
									<th class="small-txt" style="width:5%;">FILE </br> OWNER</th>
									<th class="small-txt" style="width:5%;">DATE & </br> TIME</th>
									
							</tr>
                            </thead>

                        <tbody>	
							 
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	
	
</div>

<?php include './include/script.php'; ?>

<script>
$(document).ready(function(){
    $("#branch_department").dataTable({
          "ajax" : {
                "url" : 'gdrive_conn/shared_branch_list.php',
                "type" : 'GET',
                "dataSrc" : '',
            },
            "columns" : [
                    {"data" : function(row, type ,set){
                        var display_branch_folder = null;
                        var users_num = row.users_num;
                        var gdrive_api_email = row.gdrive_api_email;
                        var full_name = row.full_name;
                        var new_storage = row.new_storage;
                        var avail_btn = row.avail_btn;
                        var branch_name = row.branch_name;
                        var accessible = row.accessible;
                        var drive_id = row.drive_id;
                        var badge = null;

                        if(new_storage == '1'){
                            badge = "&nbsp&nbsp<span class='badge badge-success'>New Storage</span>";
                        }else{
                            badge = "&nbsp&nbsp<span class='badge badge-danger'>Old Storage</span>";
                        }

                        display_branch_folder = `<large><i class="ti-folder"></i></large>
                        <a href="rmsystems.php?shared&&uid=`+ users_num +`&&gdrive_email=`+ gdrive_api_email +`&&full_name=`+ full_name +`&&drive_id=`+ drive_id +`&&new_storage=`+ new_storage +`" `+ avail_btn +`>
                        `+ branch_name +`&nbsp&nbsp<span class='badge badge-primary'>link</span>`+ accessible +` `+ badge +`</a>`;

                        return display_branch_folder;
                    }},
            ],
            "bPaginate": true,
            "scrollY":        "300px",
            "scrollX":        true,	
            "sorting":        true,	
            "scrollCollapse": true,
            "destroy": true,
            "order": [
			[ 0, 'asc' ]
			],
            "paging":         false,
            "responsive": true,

    });

    $("#recent_sharedfiles_table").dataTable({
            "ajax" : {
                "url" : 'gdrive_conn/shared_recent_list.php',
                "type" : 'GET',
                "dataSrc" : '',
            },
            "columns" : [
                    {"data" : function(row, type ,set){
                        var file_name = row.name;
                        var display_name = null;

                        display_name = "<a class='small-txt' style='width:10px;white-space: pre-wrap; word-wrap: break-word;''>" + file_name + "</a></td>";

                        return display_name;
                    }},
                    {"data" : function(row,type,set){
                        var download = row.webContentLink;
                        var view = row.webViewLink;

                        var display_download_view = '<a href="'+ download +'" target="_blank" class="badge badge-success"><h6><i class="ti-download"></i></h6></a>';
                        var display_view = '<a href="'+ view +'" target="_blank" class="badge badge-primary"><h6><i class="ti-eye"></i></h6> </a>';

                        var display_btn = display_download_view + '&nbsp&nbsp' + display_view;
                        
                        return display_btn;
                    }},
                    {"data" : function(row,type,set){
                        var owner = row.owners;
                        var display_owner = '<i class="ti-crown"></i>&nbsp&nbsp'+ owner;
                        
                        return display_owner;
                        
                    }},
                    {"data": function(row,type,set){
                        var date_created = row.modifiedTime;

                        return date_created;
                    }},
            ],
            "bPaginate": true,
            "scrollY":        "300px",
            "scrollX":        true,	
            "sorting":        true,	
            "scrollCollapse": true,
            "destroy": true,
            "paging":         false,
            "responsive": true,
            destroy : true
    });

});

</script>

<script>
[].slice.call(document.querySelectorAll('.toggleDetails')).forEach(function(e){e.onclick = function(){
	this.parentElement.querySelector('.details').classList.toggle('filelistdown')
}})


</script>


</body>
</html>