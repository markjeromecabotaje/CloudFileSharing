<!-- NavBar -->
<nav class="navbar header-navbar pcoded-header" style="background-image: url('assets/images/white_generated.jpg');">
    <div class="navbar-wrapper">

        <div class="navbar-logo" style="background-image: url('assets/images/white_generated.jpg');">
            <span class='p-2 rounded d-block' style='background-color:Orange; color:white;'><strong>Welcome <span style='color:IndianRed;'> <?php echo $dispUser['user_code'];?></span> </br>to CFSv2! </strong></span>
            <a class="mobile-menu bg-warning" id="mobile-collapse" href="#!">
                
                <i class="ti-menu"></i>
            </a>
            <a class="mobile-search morphsearch-search" href="#">
                <i class="ti-search"></i>
            </a>
            
            <a class="mobile-options">
                <i class="ti-more"></i>
            </a>
        </div>

        <div class="navbar-container container-fluid">
            <ul class="nav-left">
                <li>
                    <img src="assets/images/cfsv2s.jpg" width="130" height="80" class="img-responsive d-inline-block align-top" alt="">
                </li>
                    
                <?php include 'mystorage.php';?>
            </ul>
            <ul class="nav-right">	
                <?php if (isset($_GET['num']) && isset($_GET['toupload'])) {?>
                        <?php $num = $_GET['num']; $toupload = $_GET['toupload']; echo "<script> 
                                        alert('Succesfully Uploaded ".$num." files and shared with : ".$toupload."'); 
                                    </script>";	?>
                
                <?php }?>
                <?php if(isset($_SESSION['admin'])) {?>
                <li class="header-notification">
                        <h4><span class="badge rounded-pill bg-primary p-2">Current Managing Drive: <?php echo $_SESSION['json'];?></span></h4>			
                </li>
                
                <li class="header-notification">
                        <button type="submit" class="p-1 btn btn-round btn-grd-danger" name="admin_button" data-toggle='modal' data-target="#admin_button"> 
                            <h2><i style='margin-top:8px;' class='fa fa-fw icofont icofont-tools'></i></h2>
                            
                        </button>				
                </li>
                <?php }?>
                <li class="header-notification">							
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <span class="badge bg-c-pink count"></span>
                        <span class="ti-bell" style="font-size:24px;"></span>
                    </a>
                    <ul class="dropdown-menu show-notification" style=" height: 600%; width: 320%; overflow:auto;"></ul>				
                </li>

                <li class="header-notification">							
                    &nbsp			
                </li>
                <li class="header-notification">							
                    &nbsp			
                </li>
                <li class="header-notification">							
                    &nbsp			
                </li>

                <li class="user-profile header-notification">
                    <a href="#!">				
                        <img src="assets/images/avatar.png" class="img-radius" alt="User-Profile-Image">
                        <span><?php echo $dispUser['user_code'];?></span>
                        <i class="ti-angle-down"></i>
                    </a>
                    <ul class="show-notification profile-notification">
                        <li>
                            <i class="ti-book"></i>&nbsp&nbsp<?php echo $dispUser['gdrive_api_email'];?>
                        </li>
                        <li>
                            <a href="logout.php">
                                <i class="ti-layout-sidebar-left"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>		
            </ul>
            
        </div>
    </div>
</nav>