<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

$limit      = 10;
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start      = ($page - 1) * $limit;
$activeTab  = isset($_GET['tab']) ? $_GET['tab'] : 'total';
$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'CourierDate';
$sortOrder  = isset($_GET['order']) ? $_GET['order'] : 'DESC';

$tabQueries = [
    'total'     => "SELECT * FROM tblcourier",
    'new'       => "SELECT * FROM tblcourier WHERE (Status IS NULL OR Status='')",
    'delivered' => "SELECT * FROM tblcourier WHERE Status='Delivered'",
    'pickup'    => "SELECT * FROM tblcourier WHERE Status='Parcel Pickup'"
];
$baseQ        = $tabQueries[$activeTab] ?? $tabQueries['total'];
$result       = mysqli_query($con, "$baseQ ORDER BY $sortColumn $sortOrder LIMIT $start,$limit");
$countRow     = mysqli_fetch_assoc(mysqli_query($con, str_replace("SELECT *","SELECT COUNT(*) as total",$baseQ)));
$totalRecords = $countRow['total'];
$totalPages   = ceil($totalRecords / $limit);

function getSortUrl($col){ global $activeTab,$sortColumn,$sortOrder,$page; $no=($sortColumn==$col&&$sortOrder=='ASC')?'DESC':'ASC'; return "?tab=$activeTab&sort=$col&order=$no&page=$page"; }
function getSortIcon($col){ global $sortColumn,$sortOrder; if($sortColumn==$col) return $sortOrder=='ASC'?'▲':'▼'; return ''; }
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Admin - Manage Parcel</title>
    <link rel="icon" href="assets/images/users/favicon.ico">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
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
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                <h3 class="m-t-0 header-title">Manage Parcel</h3>
                <a href="search-courier.php" class="btn btn-primary"><i class="zmdi zmdi-search-in-file"></i>&nbsp; Search Parcel</a>
            </div>
            <div class="tab">
                <button class="tablinks <?php echo $activeTab=='total'?'active':''; ?>"     onclick="location.href='?tab=total'">Total Parcel</button>
                <button class="tablinks <?php echo $activeTab=='new'?'active':''; ?>"       onclick="location.href='?tab=new'">New Parcel</button>
                <button class="tablinks <?php echo $activeTab=='delivered'?'active':''; ?>" onclick="location.href='?tab=delivered'">Not Yet Pickup</button>
                <button class="tablinks <?php echo $activeTab=='pickup'?'active':''; ?>"    onclick="location.href='?tab=pickup'">Parcel Pickup</button>
            </div>
            <table class="table table-bordered dt-responsive nowrap" style="margin-top:10px;">
                <thead><tr>
                    <th>No.</th><th>Tracking Number</th>
                    <th><a href="<?php echo getSortUrl('SenderName'); ?>" class="sort-link">Staff Name <?php echo getSortIcon('SenderName'); ?></a></th>
                    <th><a href="<?php echo getSortUrl('RecipientName'); ?>" class="sort-link">Recipient Name <?php echo getSortIcon('RecipientName'); ?></a></th>
                    <th>Status</th>
                    <th><a href="<?php echo getSortUrl('CourierDate'); ?>" class="sort-link">Parcel Date <?php echo getSortIcon('CourierDate'); ?></a></th>
                    <th>Action</th>
                </tr></thead>
                <tbody>
                <?php $cnt=$start+1; while($row=mysqli_fetch_assoc($result)){
                    $st=$row['Status'];
                    if($st==''||$st===null) $b='<span class="badge badge-danger">New</span>';
                    elseif($st=='Parcel Pickup') $b='<span class="badge badge-warning">Parcel Pickup</span>';
                    elseif($st=='Delivered') $b='<span class="badge badge-primary">Not Yet Pickup</span>';
                    else $b='<span class="badge badge-secondary">'.htmlspecialchars($st).'</span>';
                ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row['TrackNumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['SenderName']); ?></td>
                    <td><?php echo htmlspecialchars($row['RecipientName']); ?></td>
                    <td><?php echo $b; ?></td>
                    <td><?php echo $row['CourierDate']; ?></td>
                    <td><a href="view-courier.php?editid=<?php echo $row['ID']; ?>" class="btn btn-primary btn-sm">View Details</a></td>
                </tr>
                <?php $cnt++; } ?>
                <?php if($totalRecords==0) echo '<tr><td colspan="7" class="text-center text-muted">No parcels found.</td></tr>'; ?>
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