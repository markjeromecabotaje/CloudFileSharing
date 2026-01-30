<li class="list-group-item <?php if(isset($_GET['mydrive']) && !isset($_GET['advancedsearch'])) { echo "active"; } else { echo "";}?>">
    <a href="<?php echo "rmsystems.php?mydrive";?>">
        <span class="pcoded-micon"><i class="ti-home"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">My Drive</span>
        <span class="pcoded-mcaret"></span>
    </a>
</li>

<li class="list-group-item <?php if(!isset($_GET['mydrive']) && !isset($_GET['advancedsearch']) && !isset($_GET['cv_checking']) && !isset($_GET['reports'])) { echo "active"; } else { echo "";}?>">
    <a href="rmsystems.php">
        <span class="pcoded-micon"><i class="ti-sharethis "></i><b></b></span>
            <span class="pcoded-mtext">Shared With Me</span>
        <span class="pcoded-mcaret"></span>	
    </a>
</li>

<li class="list-group-item <?php if(!isset($_GET['mydrive']) && isset($_GET['advancedsearch'])) { echo "active"; } else { echo "";}?>">
    <a class="list-group-item list-group-item-action" href="<?php echo "rmsystems.php?advancedsearch";?>">
        <span class="pcoded-micon"><i class="ti-search"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Advanced Search</span>
    </a>
</li>

<li class="list-group-item">
    <a class="list-group-item list-group-item-action" href="#swind" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#swind">
        <span class="pcoded-micon"><i class="ti-flag-alt-2"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Swindlers</span>
    </a>
</li>

<li class="list-group-item" hidden>
        <a class="list-group-item list-group-item-action" <?php if (!isset($_SESSION['memo_user_id'])){ ?>href="#memologin" data-toggle="modal" data-target="#memologin" <?php } else {?> href="memo_list.php" <?php }?>>
        <span class="pcoded-micon"><i class="ti-pin-alt"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Access Memo List</span>
    </a>
</li>

<li class="list-group-item <?php if(isset($_GET['cv_checking'])) { echo "active"; } else { echo "";}?>">
    <a class="list-group-item list-group-item-action" href="<?php echo "rmsystems.php?cv_checking";?>">
        <span class="pcoded-micon"><i class="ti-check-box"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">CV Checking</span>
    </a>
</li>

<li class="list-group-item pcoded-hasmenu <?php  if(isset($_GET['reports'])) { echo "active pcoded-trigger";}?>">
    <a href="javascript:void(0)">
        <span class="pcoded-micon"><i class="icofont icofont-chart-bar-graph"></i></span>
        <span class="pcoded-mtext"  data-i18n="nav.basic-components.main">Reports</span>
        <span class="pcoded-mcaret"></span>
    </a>
    <ul class="pcoded-submenu">
            <li class=" <?php  if(isset($_GET['subtimelogs'])) { echo "active";}?>">
            <a href="rmsystems.php?reports&&subtimelogs">
                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Submission of Timelogs</span>
                <span class="pcoded-mcaret"></span>
            </a>
        </li>
    </ul>
</li>

<!-- HO Array Account -->
<?php $HO_account = [151,163,164,165,166,167]; ?>

<?php if (isset($_SESSION['admin']) || (isset($_SESSION['user_type']) && in_array($_SESSION['cfsv2_id'], $HO_account))) {?>
<li class="list-group-item">
    <a href="gdrive/list.php">
        <span class="pcoded-micon"><i class="ti-list"></i><b></b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Google Drive All List</span>
        <span class="pcoded-mcaret"></span>
    </a>
</li>

</br>
        <li class="">
            <form method="post" enctype="multipart/form-data" action="<?php echo $url; ?>"> <!-- class="md-float-material"> -->
                <span class="pcoded-micon"><b></b></span>
                &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="submit" class="myBtn left-navi-modal2 btn btn-grd-primary" name="g_createfolders" data-toggle='modal' data-target="#gdriveCF"> 
                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Create Root Folder</span>
                </button>	
                <span class="pcoded-mcaret"></span>
            </form>							 
        </li>
        <?php } else { echo "</br>"; }?>