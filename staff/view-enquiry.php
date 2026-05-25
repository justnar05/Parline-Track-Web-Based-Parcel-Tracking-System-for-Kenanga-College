<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']) == 0) { header('location:logout.php'); exit(); }

$vid = intval($_GET['viewid']);
mysqli_query($con, "UPDATE tblcontact SET IsRead='1' WHERE ID='$vid'");
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | View Enquiry</title>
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
            <h4 class="m-t-0 header-title">View Enquiry</h4>
            <?php
            $ret = mysqli_query($con, "SELECT * FROM tblcontact WHERE ID='$vid'");
            while ($row = mysqli_fetch_array($ret)) { ?>
            <table class="table table-bordered" style="width:100%;">
                <tr><th width="20%">Name</th><td><?php echo htmlspecialchars($row['Name']); ?></td></tr>
                <tr><th>Email</th><td><?php echo htmlspecialchars($row['Email']); ?></td></tr>
                <tr><th>Mobile Number</th><td><?php echo htmlspecialchars($row['MobileNumber']); ?></td></tr>
                <tr><th>Message</th><td><?php echo nl2br(htmlspecialchars($row['Message'])); ?></td></tr>
                <tr><th>Enquiry Date</th><td><?php echo $row['MsgDate']; ?></td></tr>
            </table>
            <?php } ?>
            <a href="manage-enquiry.php" class="btn btn-secondary mt-2">Back</a>
        </div></div></div>
        <?php include_once('includes/footer.php'); ?>
    </div></div></div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>
    <script>$(document).ready(function(){ $('.dropdown-toggle').dropdown(); });</script>
</div>
</body>
</html>
