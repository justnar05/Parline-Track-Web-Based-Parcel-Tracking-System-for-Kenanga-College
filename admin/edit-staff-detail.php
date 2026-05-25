<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_POST['submit'])) {
    $eid           = intval($_GET['editid']);
    $staffname     = mysqli_real_escape_string($con, $_POST['staffname']);
    $smobnumber    = mysqli_real_escape_string($con, $_POST['mobilenumber']);
    $semail        = mysqli_real_escape_string($con, $_POST['email']);
    $staffposition = mysqli_real_escape_string($con, $_POST['staffposition']);
    $q = mysqli_query($con, "UPDATE tblstaff SET StaffName='$staffname',StaffMobilenumber='$smobnumber',StaffEmail='$semail',StaffPosition='$staffposition' WHERE ID='$eid'");
    if ($q) {
        echo '<script>alert("Staff Detail has been updated.")</script>';
        echo "<script>window.location.href='manage-staff.php'</script>";
    } else {
        echo '<script>alert("Something Went Wrong.")</script>';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Edit Staff</title>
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
        <div class="row"><div class="col-xl-12"><div class="page-title-box">
            <h4 class="page-title float-left">Edit Staff</h4><div class="clearfix"></div>
        </div></div></div>
        <div class="row"><div class="col-md-12"><div class="card-box">
            <h4 class="header-title m-t-0 m-b-30">Staff Detail</h4>
            <form name="addbranch" method="post">
                <?php
                $cid = intval($_GET['editid']);
                $ret = mysqli_query($con, "SELECT * FROM tblstaff WHERE ID='$cid'");
                while ($row = mysqli_fetch_array($ret)) { ?>
                <div class="form-group row"><label class="col-2 col-form-label">Staff ID</label><div class="col-10"><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['StaffID']); ?>" readonly></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Staff Name</label><div class="col-10"><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['StaffName']); ?>" name="staffname" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Mobile Number</label><div class="col-10"><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['StaffMobilenumber']); ?>" name="mobilenumber" maxlength="15" pattern="[0-9]+"></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Email</label><div class="col-10"><input class="form-control" type="email" value="<?php echo htmlspecialchars($row['StaffEmail']); ?>" name="email" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Position</label><div class="col-10"><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['StaffPosition']); ?>" name="staffposition" required></div></div>
                <?php } ?>
                <div class="form-group row"><div class="col-10 offset-2">
                    <button type="submit" name="submit" class="btn btn-primary">Update</button>
                    <a href="manage-staff.php" class="btn btn-secondary ml-2">Cancel</a>
                </div></div>
            </form>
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
