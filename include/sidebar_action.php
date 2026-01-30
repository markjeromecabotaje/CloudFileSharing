<?php 
    if (isset($_SESSION['cfsv2_id'])) {
?>
        
        <li class="">				
                <form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
                &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="submit" class="left-navi-modal2 btn btn-grd-primary" name="g_upload" data-toggle='modal' id='upload_share' data-target="#gdriveModal"> 
                        <i class='icofont icofont-upload-alt'></i>
                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Upload Files & Share</span>
                    </button>	
                </form>
        </li>	
    </ul>
    <div class="pcoded-navigatio-lavel" data-i18n="nav.category.forms">Memo</div>
    <ul class="pcoded-item pcoded-left-item">
        <li class="list-group-item">
            <a class="list-group-item list-group-item-action" <?php if (!isset($_SESSION['memo_user_id'])){ ?>href="#memologin" data-toggle="modal" data-target="#memologin" <?php } else {?> href="memo_list.php" <?php }?>>
                <span class="pcoded-micon"><i class="ti-pin-alt"></i><b></b></span>
                    <span class="pcoded-mtext" data-i18n="nav.dash.main"> <span class="text-danger">*</span> Access Memo List &nbsp  <span class="text-danger"> (<h5 class="d-inline"><i class="icofont icofont-repair"></i></h5>) </span></span>
            </a>
        </li>
    </ul>
    
<?php 
    } 
?>