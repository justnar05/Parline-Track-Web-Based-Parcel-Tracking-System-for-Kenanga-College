<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_GET['inactiveid'])) {
    mysqli_query($con, "UPDATE tblstaff SET status='0' WHERE ID='".intval($_GET['inactiveid'])."'");
    $msg = "Account set to Inactive successfully.";
}
if (isset($_GET['activeid'])) {
    mysqli_query($con, "UPDATE tblstaff SET status='1' WHERE ID='".intval($_GET['activeid'])."'");
    $msg = "Account set to Active successfully.";
}
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $bid = intval($_GET['bid']);
    $q   = mysqli_query($con, "DELETE FROM tblstaff WHERE ID='$bid'");
    if ($q) {
        echo "<script>alert('Staff Record deleted successfully.');</script>";
        echo "<script>document.location='manage-staff.php';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}

$limit      = 10;
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start      = ($page - 1) * $limit;
$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'StaffID';
$sortOrder  = isset($_GET['order']) ? $_GET['order'] : 'ASC';
$result     = mysqli_query($con, "SELECT * FROM tblstaff ORDER BY $sortColumn $sortOrder LIMIT $start,$limit");
$countRow   = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) total FROM tblstaff"));
$totalPages = ceil($countRow['total'] / $limit);

function sIcon($col,$cur,$ord){ if($col==$cur) return $ord=='ASC'?'&#9650;':'&#9660;'; return ''; }
function sLink($col,$cur,$ord){ $no=($col==$cur&&$ord=='ASC')?'DESC':'ASC'; return "?sort=$col&order=$no"; }
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Manage Staff</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <style>.sort-link{color:#333;text-decoration:none;}.sort-link:hover{text-decoration:underline;}</style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-12"><div class="card-box">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <h4 class="m-t-0 header-title">Staff Details</h4>
                <a href="add-staff.php" class="btn btn-primary"><i class="zmdi zmdi-account-add"></i>&nbsp; Add Staff</a>
            </div>
            <?php if (!empty($msg)) echo "<div class='alert alert-success'><strong>Message!</strong> $msg</div>"; ?>
            <table class="table table-bordered dt-responsive nowrap">
                <thead><tr>
                    <th>No.</th>
                    <th><a href="<?php echo sLink('StaffID',$sortColumn,$sortOrder); ?>" class="sort-link">Staff ID <?php echo sIcon('StaffID',$sortColumn,$sortOrder); ?></a></th>
                    <th><a href="<?php echo sLink('StaffName',$sortColumn,$sortOrder); ?>" class="sort-link">Staff Name <?php echo sIcon('StaffName',$sortColumn,$sortOrder); ?></a></th>
                    <th>Mobile Number</th>
                    <th><a href="<?php echo sLink('StaffPosition',$sortColumn,$sortOrder); ?>" class="sort-link">Position <?php echo sIcon('StaffPosition',$sortColumn,$sortOrder); ?></a></th>
                    <th>Action</th>
                </tr></thead>
                <tbody>
                <?php $cnt=$start+1; while($row=mysqli_fetch_array($result)){ ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row['StaffID']); ?></td>
                    <td><?php echo htmlspecialchars($row['StaffName']); ?></td>
                    <td><?php echo htmlspecialchars($row['StaffMobilenumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['StaffPosition']); ?></td>
                    <td>
                        <a href="edit-staff-detail.php?editid=<?php echo $row['ID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <?php if ($row['status'] == '1') { ?>
                            <a href="manage-staff.php?inactiveid=<?php echo $row['ID']; ?>" onclick="return confirm('Set to Inactive?');" class="btn btn-warning btn-sm">Inactive</a>
                        <?php } else { ?>
                            <a href="manage-staff.php?activeid=<?php echo $row['ID']; ?>" onclick="return confirm('Set to Active?');" class="btn btn-success btn-sm">Active</a>
                        <?php } ?>
                        <a href="manage-staff.php?action=delete&bid=<?php echo $row['ID']; ?>" onclick="return confirm('Delete this record?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php $cnt++; } ?>
                </tbody>
            </table>
            <nav><ul class="pagination justify-content-center">
                <?php if($page>1): ?><li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>">Previous</a></li><?php endif; ?>
                <?php for($i=1;$i<=$totalPages;$i++): ?><li class="page-item <?php echo $i==$page?'active':''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>"><?php echo $i; ?></a></li><?php endfor; ?>
                <?php if($page<$totalPages): ?><li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>&sort=<?php echo $sortColumn; ?>&order=<?php echo $sortOrder; ?>">Next</a></li><?php endif; ?>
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
