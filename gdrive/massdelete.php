<html lang="en">

<head>
    <title>RM Systems</title>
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
      <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
      <!-- Google font--><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,800" rel="stylesheet">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="assets/css/bootstrap/css/bootstrap.min.css">
      <!-- themify-icons line icon -->
      <link rel="stylesheet" type="text/css" href="assets/icon/themify-icons/themify-icons.css">
      <!-- ico font -->
      <link rel="stylesheet" type="text/css" href="assets/icon/icofont/css/icofont.css">
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="assets/css/style.css">
	  <link rel="stylesheet" type="text/css" href="assets/css/style2.css">
      <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
      <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
      <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
	  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
	  
	
  </head>

  <body>
  

<?php
error_reporting(E_ERROR | E_PARSE);
session_start();
require __DIR__ . '/vendor/autoload.php';
include '../cfs_functions.php';
require __DIR__ . '/functions.php';

echo $_SESSION['json'];
echo $_SESSION['json_email'];
  $client = new Google_Client();
  $client->setApplicationName('Google Drive API PHP Quickstart');
  $client->setAuthConfig('json/'. $_SESSION['json'] . '.json');
  $client->setScopes(Google_Service_Drive::DRIVE);
  $client->setSubject($_SESSION['json_email']);
  $client->setAccessType('offline');
		

echo "This is your Google Drive";
 
    echo "

	<table id='example' class='display' style='width:100%'>
				<thead>
				<tr>
					<th>Name</th>
					<th>File ID</th>
					<th>Delete</th>
					<th>Owner</th>
					<th>Type</th>
				</tr>
				</thead>
				<tbody>
					";
					
    $service = new Google_Service_Drive($GLOBALS['client']);

   //change this query to a specific file name or folder to delete. sample: mimetype='application/vnd.google-apps.folder' and name='samplename' 
		$parameters['q'] = "mimeType='application/vnd.google-apps.folder' and trashed=false";
		$parameters['fields'] = 'files(id, name,modifiedTime,owners,permissions), nextPageToken';
   //-----
    $files = $service->files->listFiles($parameters);

		if (isset($_POST['delete'])) {
			$id = $_POST['fileid'];
			$service->files->delete($id);
		}
    foreach( $files as $k => $file ){
		$owner = $file['owners'];
		foreach ($owner as $pp => $getowner2){
        echo "    
				<tr>
					<td> {$file['name']}  		</td>
					<td> {$file['id']}  		</td>
					<td> <form action='' method='post'><input type='text' name='fileid' value='{$file['id']}' hidden readonly> <button name='delete' value='deleteme'>delete me</button> </form>     </td>
					<td> {$file['mimeType']}    </td>
					<td> ".retrieve_name($getowner2['emailAddress'])."    </td>
			";
		echo "
				</tr>	";
			}
	}
    echo "</tbody>		  
		</table>";



//try {
            //    // subfiles
			//	$parameters2['q'] = "'{$file['id']}' in parents";
			//	$parameters2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
            //    $sub_files = $service->files->listFiles($parameters2);
            //    echo "<ul>";
            //    foreach( $sub_files as $kk => $sub_file ) {
            //        echo "<li> {$sub_file['name']} - --- {$sub_file['id']} --- {$sub_file['webContentLink']}  ---- ". $sub_file['mimeType'] ." </li>";
			//		
			//		//try {
			//		//		// subfiles
			//		//		$subfiles_2['q'] = "'{$sub_file['id']}' in parents";
			//		//		$subfiles_2['fields'] = 'files(id, name, modifiedTime, mimeType, parents, trashed, permissions, webViewLink, webContentLink, exportLinks), nextPageToken'; 
			//		//		$sub_files_two_2 = $service->files->listFiles($subfiles_2);
			//		//		echo "<ul>";
			//		//		foreach( $sub_files_two_2 as $uu => $sub_file_2 ) {
			//		//			echo "<li> {$sub_file_2['name']} - {$sub_file_2['id']}  ---- ". $sub_file_2['mimeType'] ." </li>";
			//		//		}
			//		//		echo "</ul>";
			//		//	} 
			//		//catch (\Throwable $th) {
			//		//	// dd($th);
			//		//	}
            //    }
            //    echo "</ul>";
			//	
            //} 
			//
			//catch (\Throwable $th) {
            //    // dd($th);
            //}
			
?>

<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
$("#example").dataTable();
</script>
</body>
</html>