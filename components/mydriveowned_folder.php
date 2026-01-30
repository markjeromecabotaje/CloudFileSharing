<?php if(isset($_GET['mydrive']) && isset($_GET['id'])) {?>
    <div class="page-header card">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <i class="icofont icofont-home bg-c-blue"></i>
                    <div class="d-inline">
                        <h5><?php 
                        $foldername = $_GET['foldername'];

                            echo  "Sharing with : </h5>";
                            echo "<h3 class='p-3 rounded' style='background-color:skyblue; color:white;'><strong>";
                            echo $foldername;
                            echo  "</strong></h3>";
                        
                        ?>
                        <span class="text-lowercase"></span>
                        <span class="text-nowrap">*Note: The ff. folders contains files that you uploaded and shared with this branch</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

        
        <?php 
            if($_SESSION['cfsv2_id'] == 174){
                include "mydriveowned_folder_table.php";
            }else{
                // include "./get_owned_folder.php";
                include "mydriveowned_folder_table.php";
            }
        ?>
                    
                        
<?php }?>