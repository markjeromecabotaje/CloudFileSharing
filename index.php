<?php
@ob_start();
ini_set('session.gc_maxlifetime', 86400);  // 1 day
ini_set('session.cookie_lifetime', 86400); // 1 day
@session_start();
?>
<html lang="en">

<head>
    <title>CFSv2 </title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="CodedThemes">
    <meta name="keywords" content=" Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
    <meta name="author" content="CodedThemes">
    <!-- Favicon icon -->
    <link rel="icon" href="assets/images/favicon.gif" type="image/x-icon">
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,800" rel="stylesheet">
    <!-- Required Fremwork -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap/css/bootstrap.min.css">
    <!-- themify-icons line icon -->
    <link rel="stylesheet" type="text/css" href="assets/icon/themify-icons/themify-icons.css">
    <!-- ico font -->
    <link rel="stylesheet" type="text/css" href="assets/icon/icofont/css/icofont.css">
    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>

<body class="fix-menu">
    <!-- Pre-loader start -->
<div class="theme-loader">
    <div class="ball-scale">
        <div class='contain'>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
            <div class="ring"><div class="frame"></div></div>
        </div>
    </div>
</div>
    <!-- Pre-loader end -->
	
<?php
$msg = '';
include 'conndb.php';

if (isset($_POST['login_Submit']) && !empty($_POST['login_userCode']) 
       && !empty($_POST['login_userPass'])) {
			
			$login_userCode =  mysqli_real_escape_string($myquery, $_POST['login_userCode']);
			$login_userPass =  mysqli_real_escape_string($myquery, $_POST['login_userPass']);
			$dispRM_users = $myquery->query("Select * From `rm_system_users` T1 
												  LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
														where T1.`user_code` = '$login_userCode' and T1.`pword` = '$login_userPass'");			
			$auth_user = $dispRM_users->fetch_assoc();
               
			
			   if ($_POST['login_userCode'] == $auth_user['user_code'] && 
                  $_POST['login_userPass'] == $auth_user['pword']) {


                    if($auth_user['updated_form'] == 0){
                        $errormessage = "<p class='text-danger text-left m-b-0'>*Kailangan namin ang inyong feedback upang ipagpatuloy natin ang paggamit sa cfsv2 <br>
                                        At ibigay ang screenshot sa ating grupo sa teams CFS Concerns <br>
                                        Upang maiactivate natin uli ang inyong account.! <br> </p> <p class='text-primary text-left m-b-0'>Iclick ang form na ito para makapagfillup <a href='https://forms.gle/uTtcZJS6w2sANkMZ6' class='font-weight-bold'>https://forms.gle/uTtcZJS6w2sANkMZ6</a></p>";
                    }else{
                        $_SESSION['valid'] = true;
                        $_SESSION['timeout'] = time();
                        $_SESSION['cfsv2_id'] = $auth_user['users_num'];
                        $_SESSION['usercode'] = $auth_user['user_code'];
                        $_SESSION['json'] = $auth_user['gdrive_api_json'];
                        $_SESSION['json_email'] = $auth_user['gdrive_api_email'];
                        

                        //   Added Name Mark
                        $_SESSION['full_name'] = $auth_user['full_name'];
                        $_SESSION['new_storage'] = $auth_user['new_storage'];
                        $_SESSION['user_type'] = $auth_user['user_type'];

                            if($auth_user['users_num'] == '52' || $auth_user['users_num'] == '168') {
                                    $_SESSION['admin'] = 'admin';
                            }

                        if($_SESSION['user_type'] == 'HO'){
                            header("location: rmsystems.php");
                        }else{
                            header("location: rmsystems.php?mydrive");
                        }
                        
                        
                    }

                
				  
               }else {
                  $errormessage = "<p class='text-danger text-left m-b-0'>*Incorrect Username or Passsword!</p>";
               }
            }


if(isset($_SESSION['cfsv2_id'])){
    // // if($_SESSION['cfsv2_id'] == '174'){
    //     header("location: rmsystems.php?mydrive");
    // // }else{
    // //     header("location: rmsystems.php");
    // // }

    if($_SESSION['user_type'] == 'HO'){
        header("location: rmsystems.php");
    }else{
        header("location: rmsystems.php?mydrive");
    }
		
}

?>
	 
    <section class="login p-fixed d-flex text-center bg-primary common-img-bg">
        <!-- Container-fluid starts -->
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
                    <div class="login-card card-block auth-body mr-auto ml-auto">
                        <form action="index.php" method="post" class="md-float-material">
                            <div class="text-center">
                                <img src="assets/images/cfs.png" style="height:15%; width:60%" alt="logo.png">
                            </div>
                            <div class="auth-box">
                                <div class="row m-b-20">
									<div class="sub-title"><img src="assets/images/ef.png" width="105%" alt="logo.png"> </div>
                                    <div class="col-md-10">
										
                                        <h3 class='p-3 rounded text-left' style='background-color:lightsalmon; color:white;'><strong>Welcome to CFS v2.0</strong></h3> 
							
										<h3><?php if (isset($_POST['login_Submit']) && !empty($_POST['login_userCode']) 
																							&& !empty($_POST['login_userPass'])) { 
																									echo $errormessage; }?></h3>
                                    </div>
                                </div>
                                <hr/>
                                <div class="input-group">
									<span class="input-group-addon"><i class="ti-user"></i></span>
                                    <input type="text" class="form-control" name="login_userCode" placeholder="Usercode" required>
                                </div>
                                <div class="input-group">
									<span class="input-group-addon"><i class="ti-lock"></i></span>
                                    <input type="password" class="form-control" name="login_userPass" placeholder="Password" required>
                                </div>
								
							
                                    <input type="text" class="form-control" id="date" name="date" placeholder="DateTime" hidden>
                                    <span class="md-line"></span>
                               
                                <div class="row m-t-30">
                                    <div class="col-md-12">
                                        <button type="submit" name="login_Submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">Sign in</button>
										<button type="submit" name="datebtn" id="datebtn" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" hidden>Date Sample</button>
                                    </div>
                                </div>
								
                                <div class="row">
						
                                    <div class="col-md-10">
                                        <p class="text-inverse text-left m-b-4">Thank you and enjoy our file sharing system,</p>
                                        <p class="text-inverse text-left"><b>FMC IT Team.</b></p>
                                    </div>
									<div class="col-md-12">
										<img src="assets/images/multiline_logo.png" width="60%" alt="multiline_logo.png"></br>
									</div>
									
                               
                                </div>

                            </div>
                        </form>
                        <!-- end of form -->
                    </div>
                    <!-- Authentication card end -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>


    <div class="modal fade" id="notificate_modal" role="dialog" aria-labelledby="notifmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h2 class='p-1 rounded d-block' style='background-color:SandyBrown; color:white;'><strong>Alert...</strong></h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <div class="modal-body">
                    Kailangan namin ang inyong feedback upang ipagpatuloy natin ang paggamit sa cfsv2
                    At ibigay ang screenshot sa ating grupo sa teams CFS Concerns
                    Upang maiactivate natin uli ang inyong account.
                </div>
            </div>
        </div>
    </div>

    <!-- Required Jquery -->
    <script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
    <script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="assets/js/modernizr/modernizr.js"></script>
    <script type="text/javascript" src="assets/js/modernizr/css-scrollbars.js"></script>
    <script type="text/javascript" src="assets/js/common-pages.js"></script>
	
</body>

</html>
