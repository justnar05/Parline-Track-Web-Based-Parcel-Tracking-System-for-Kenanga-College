<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

// Admin can delete history records only
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $ctid = intval($_GET['ctid']);
    $cid  = intval($_GET['cid']);
    $q    = mysqli_query($con, "DELETE FROM tblcouriertracking WHERE ID='$ctid'");
    if ($q) {
        echo "<script>alert('History deleted.');</script>";
        echo "<script>document.location='view-courier.php?editid=$cid';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}

$cid = intval($_GET['editid']);
$ret = mysqli_query($con, "SELECT * FROM tblcourier WHERE ID='$cid'");
$row = mysqli_fetch_array($ret);
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Admin - Parcel Details</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-12"><div class="card-box">
            <h4 class="m-t-0 header-title">Parcel Details</h4>
            <?php if ($row) {
                $status = $row['Status'];
                if ($status==''||$status===null) $bHtml='<span class="badge badge-danger">New</span>';
                elseif ($status=='Parcel Pickup') $bHtml='<span class="badge badge-warning">Parcel Pickup</span>';
                elseif ($status=='Delivered') $bHtml='<span class="badge badge-primary">Not Yet Pickup</span>';
                else $bHtml='<span class="badge badge-secondary">'.htmlspecialchars($status).'</span>';
            ?>
            <p><strong>Tracking Number:</strong> <?php echo htmlspecialchars($row['TrackNumber']); ?></p>
            <p><strong>Parcel Date:</strong> <?php echo $row['CourierDate']; ?></p>
            <div class="row">
                <div class="col-6">
                    <table class="table table-bordered">
                        <tr><th colspan="2" class="text-center">Staff Details</th></tr>
                        <tr><th>Name</th><td><?php echo htmlspecialchars($row['SenderName']); ?></td></tr>
                        <tr><th>Contact</th><td><?php echo htmlspecialchars($row['SenderContactnumber']); ?></td></tr>
                        <tr><th>Position</th><td><?php echo htmlspecialchars($row['SenderPosition']); ?></td></tr>
                    </table>
                </div>
                <div class="col-6">
                    <table class="table table-bordered">
                        <tr><th colspan="2" class="text-center">Recipient Details</th></tr>
                        <tr><th>Name</th><td><?php echo htmlspecialchars($row['RecipientName']); ?></td></tr>
                        <tr><th>Contact</th><td><?php echo htmlspecialchars($row['RecipientContactnumber']); ?></td></tr>
                        <tr><th>Room</th><td><?php echo htmlspecialchars($row['RecipientRoom']); ?></td></tr>
                    </table>
                </div>
            </div>
            <p><strong>Status:</strong> <?php echo $bHtml; ?></p>

            <?php
            // JOIN query - exact reference
            $ret1  = mysqli_query($con, "SELECT t.remark, t.status AS corstatus, t.StatusDate, t.ID AS trackid, c.ID AS cid
                FROM tblcourier c JOIN tblcouriertracking t ON t.CourierId=c.ID WHERE c.ID='$cid' ORDER BY t.StatusDate DESC");
            $count = mysqli_num_rows($ret1);
            if ($count > 0) { ?>
            <table class="table table-bordered">
                <tr align="center"><th colspan="5">Parcel History</th></tr>
                <tr><th>#</th><th>Remark</th><th>Status</th><th>Time</th><th>Action</th></tr>
                <?php $cnt=1; while ($row1=mysqli_fetch_array($ret1)) {
                    $s=$row1['corstatus'];
                    if($s==''||$s===null) $b='<span class="badge badge-danger">New</span>';
                    elseif($s=='Parcel Pickup') $b='<span class="badge badge-warning">Parcel Pickup</span>';
                    elseif($s=='Delivered') $b='<span class="badge badge-primary">Not Yet Pickup</span>';
                    else $b='<span class="badge badge-secondary">'.htmlspecialchars($s).'</span>';
                ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row1['remark']); ?></td>
                    <td><?php echo $b; ?></td>
                    <td><?php echo $row1['StatusDate']; ?></td>
                    <td><a href="view-courier.php?action=delete&ctid=<?php echo $row1['trackid']; ?>&cid=<?php echo $row1['cid']; ?>"
                        onclick="return confirm('Delete this record?');" class="btn btn-danger btn-sm">Delete</a></td>
                </tr>
                <?php $cnt++; } ?>
            </table>
            <?php } ?>

            <a href="parcel-management.php" class="btn btn-secondary mt-2">Back to Parcel List</a>
            <?php } else { echo "<p>No parcel details found.</p>"; } ?>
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