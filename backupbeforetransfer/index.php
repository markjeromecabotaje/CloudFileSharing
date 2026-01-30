<?php
@ob_start();
@session_start();
?>
<html lang="en">

<head>
    <title>CFSv2 </title>
    <!-- HTML5 Shim and Respond.js IE9 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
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
				
		include 'conndb.php';


			$login_userCode =  mysqli_real_escape_string($myquery, $_POST['login_userCode']);
			$login_userPass =  mysqli_real_escape_string($myquery, $_POST['login_userPass']);
			$dispRM_users = $myquery->query("Select * From `rm_system_users` T1 
												  LEFT JOIN `rm_system_driveinfo` T2 ON T1.`drive_id` = T2.`drive_id` 
														where T1.`user_code` = '$login_userCode' and T1.`pword` = '$login_userPass'");			
			$auth_user = $dispRM_users->fetch_assoc();
               
			
			   if ($_POST['login_userCode'] == $auth_user['user_code'] && 
                  $_POST['login_userPass'] == $auth_user['pword']) {
                  $_SESSION['valid'] = true;
                  $_SESSION['timeout'] = time();
                  $_SESSION['cfsv2_id'] = $auth_user['users_num'];
                  $_SESSION['usercode'] = $auth_user['user_code'];
				  $_SESSION['json'] = $auth_user['gdrive_api_json'];
				  $_SESSION['json_email'] = $auth_user['gdrive_api_email'];
					if($auth_user['users_num'] == '52') {
							 $_SESSION['admin'] = 'admin';
					}
                  
                  header("location: rmsystems.php");
				  
               }else {
                  $errormessage = "<p class='text-danger text-left m-b-0'>*Incorrect Username or Passsword!</p>";
               }
            }
if(isset($_SESSION['cfsv2_id'])){
	
		header("location: rmsystems.php");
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
                               
								
                                <!--<div class="row m-t-25 text-left">
                                <!--    <div class="col-sm-7 col-xs-12">
                                <!--        <div class="checkbox-fade fade-in-primary">
                                <!--            <label>
                                <!--                <input type="checkbox" value="">
                                <!--                <!--<span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span> -->
                                <!--               <!-- <span class="text-inverse">Remember me</span> -->
                                <!--            </label>
                                <!--        </div>
                                <!--    </div>
                                <!--    <div class="col-sm-5 col-xs-12 forgot-phone text-right">
                                <!--        <!-- <a href="auth-reset-password.html" class="text-right f-w-600 text-inverse"> Forgot Your Password?</a> -->
                                <!--    </div>
                                <!--</div> -->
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
    <!-- Warning Section Starts -->
    <!-- Older IE warning message -->
    <!--[if lt IE 9]>
<div class="ie-warning">
    <h1>Warning!!</h1>
    <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
    <div class="iew-container">
        <ul class="iew-download">
            <li>
                <a href="http://www.google.com/chrome/">
                    <img src="assets/images/browser/chrome.png" alt="Chrome">
                    <div>Chrome</div>
                </a>
            </li>
            <li>
                <a href="https://www.mozilla.org/en-US/firefox/new/">
                    <img src="assets/images/browser/firefox.png" alt="Firefox">
                    <div>Firefox</div>
                </a>
            </li>
            <li>
                <a href="http://www.opera.com">
                    <img src="assets/images/browser/opera.png" alt="Opera">
                    <div>Opera</div>
                </a>
            </li>
            <li>
                <a href="https://www.apple.com/safari/">
                    <img src="assets/images/browser/safari.png" alt="Safari">
                    <div>Safari</div>
                </a>
            </li>
            <li>
                <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                    <img src="assets/images/browser/ie.png" alt="">
                    <div>IE (9 & above)</div>
                </a>
            </li>
        </ul>
    </div>
    <p>Sorry for the inconvenience!</p>
</div>
<![endif]-->
    <!-- Warning Section Ends -->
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
