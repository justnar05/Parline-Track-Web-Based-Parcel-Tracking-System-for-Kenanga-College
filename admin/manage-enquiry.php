<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $vid = intval($_GET['vid']);
    $tab = isset($_GET['tab']) ? $_GET['tab'] : 'all';
    $q   = mysqli_query($con, "DELETE FROM tblcontact WHERE ID='$vid'");
    if ($q) {
        echo "<script>alert('Enquiry deleted.');</script>";
        echo "<script>window.location.href='manage-enquiry.php?tab=$tab';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}

$limit      = 10;
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start      = ($page - 1) * $limit;
$activeTab  = isset($_GET['tab']) ? $_GET['tab'] : 'all';
$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'MsgDate';
$sortOrder  = isset($_GET['order']) ? $_GET['order'] : 'DESC';

$tabQueries = [
    'all'    => "SELECT * FROM tblcontact",
    'unread' => "SELECT * FROM tblcontact WHERE IsRead IS NULL",
    'read'   => "SELECT * FROM tblcontact WHERE IsRead='1'"
];

$query        = ($tabQueries[$activeTab] ?? $tabQueries['all']) . " ORDER BY $sortColumn $sortOrder LIMIT $start,$limit";
$result       = mysqli_query($con, $query);
$countQ       = str_replace("SELECT *","SELECT COUNT(*) as total",$tabQueries[$activeTab] ?? $tabQueries['all']);
$countRow     = mysqli_fetch_assoc(mysqli_query($con, $countQ));
$totalRecords = $countRow['total'];
$totalPages   = ceil($totalRecords / $limit);

function sortIcon($col,$cur,$ord){ if($col==$cur) return $ord=='ASC'?'&#9650;':'&#9660;'; return ''; }
function sortLink($col,$cur,$ord,$tab){ $no=($col==$cur&&$ord=='ASC')?'DESC':'ASC'; return "?tab=$tab&sort=$col&order=$no"; }
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Admin - Manage Enquiries</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <style>
        .tab{overflow:hidden;border:1px solid #000;background-color:#A0D8D8;border-radius:3px;}
        .tab button{background-color:inherit;float:left;border:none;outline:none;cursor:pointer;padding:14px 16px;transition:0.3s;border-radius:3px;}
        .tab button:hover,.tab button.active{background-color:#C8A951;border:1px solid #000;}
        .sort-link{color:#333;text-decoration:none;}.sort-link:hover{text-decoration:underline;}
    </style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-12"><div class="card-box">
            <h4 class="m-t-0 header-title">Manage Enquiries</h4>
            <div class="tab">
                <button class="tablinks <?php echo $activeTab=='all'?'active':''; ?>"    onclick="location.href='?tab=all'">All Enquiries</button>
                <button class="tablinks <?php echo $activeTab=='unread'?'active':''; ?>" onclick="location.href='?tab=unread'">Unread Enquiries</button>
                <button class="tablinks <?php echo $activeTab=='read'?'active':''; ?>"   onclick="location.href='?tab=read'">Read Enquiries</button>
            </div>
            <table class="table table-bordered dt-responsive nowrap">
                <thead><tr>
                    <th>No.</th>
                    <th><a href="<?php echo sortLink('Name',$sortColumn,$sortOrder,$activeTab); ?>" class="sort-link">Name <?php echo sortIcon('Name',$sortColumn,$sortOrder); ?></a></th>
                    <th><a href="<?php echo sortLink('Email',$sortColumn,$sortOrder,$activeTab); ?>" class="sort-link">Email <?php echo sortIcon('Email',$sortColumn,$sortOrder); ?></a></th>
                    <th>Mobile Number</th>
                    <th><a href="<?php echo sortLink('MsgDate',$sortColumn,$sortOrder,$activeTab); ?>" class="sort-link">Date <?php echo sortIcon('MsgDate',$sortColumn,$sortOrder); ?></a></th>
                    <th>Action</th>
                </tr></thead>
                <tbody>
                <?php $cnt=$start+1; while($row=mysqli_fetch_array($result)){ ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row['Name']); ?></td>
                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                    <td><?php echo htmlspecialchars($row['MobileNumber']); ?></td>
                    <td><?php echo $row['MsgDate']; ?></td>
                    <td>
                        <a href="view-enquiry.php?viewid=<?php echo $row['ID']; ?>" class="btn btn-primary btn-sm">View</a>
                        <a href="?tab=<?php echo $activeTab; ?>&action=delete&vid=<?php echo $row['ID']; ?>"
                            onclick="return confirm('Delete this enquiry?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php $cnt++; } ?>
                <?php if($totalRecords==0) echo '<tr><td colspan="6" class="text-center text-muted">No enquiries found.</td></tr>'; ?>
                </tbody>
            </table>
            <nav><ul class="pagination justify-content-center">
                <?php if($page>1): ?><li class="page-item"><a class="page-link" href="?tab=<?php echo $activeTab; ?>&page=<?php echo $page-1; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>">Previous</a></li><?php endif; ?>
                <?php for($i=1;$i<=$totalPages;$i++): ?><li class="page-item <?php echo $i==$page?'active':''; ?>"><a class="page-link" href="?tab=<?php echo $activeTab; ?>&page=<?php echo $i; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>"><?php echo $i; ?></a></li><?php endfor; ?>
                <?php if($page<$totalPages): ?><li class="page-item"><a class="page-link" href="?tab=<?php echo $activeTab; ?>&page=<?php echo $page+1; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>">Next</a></li><?php endif; ?>
            </ul></nav>
        </div></div></div>
        <?php include_once('includes/footer.php'); ?>
    </div></div></div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/detect.js"></script>
    <script src="assets/js/fastclick.js"></script>
    <script src="assets/js/jquery.blockUI.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.nicescroll.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>
    <script>$(document).ready(function(){ $('.dropdown-toggle').dropdown(); });</script>
</div>
</body>
</html>
