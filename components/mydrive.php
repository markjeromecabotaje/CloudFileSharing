<!-- MyDrive Page -->
<?php if(isset($_GET['mydrive']) && !isset($_GET['id'])) {?>
    <div class="page-header card">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <i class="icofont icofont-home bg-c-blue"></i>
                    <div class="d-inline">
                        <h4>My Drive</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>My Drive</strong></h3>
            <h4>List of your uploaded folders/files</h4>
            <span>*Click on a folder name to check subfolder dates</span>
        </div>

        <div class="card-block table-border-style p-3">
            <div class="table-responsive">
                    
                    <?php 
                    if($_SESSION['cfsv2_id'] == 174){
                        include 'mydrive_table.php';
                    }else{
                        // include './drivelist_owned.php';
                        include 'mydrive_table.php';
                    }

                    
                    
                    ?>
            </div>
        </div>
    </div>
    
<?php }?>