<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_POST['submit'])) {
    $staffid     = $_SESSION['cmssid'];
    $cpassword   = md5($_POST['currentpassword']);
    $newpassword = md5($_POST['newpassword']);
    $q = mysqli_query($con, "SELECT ID FROM tblstaff WHERE ID='$staffid' AND StaffPassword='$cpassword'");
    if (mysqli_num_rows($q) > 0) {
        $r = mysqli_query($con, "UPDATE tblstaff SET StaffPassword='$newpassword' WHERE ID='$staffid'");
        if ($r) {
            echo '<script>alert("Your password has been successfully changed.")</script>';
            echo "<script>window.location.href='changepassword.php'</script>";
        }
    } else {
        echo '<script>alert("Your current password is incorrect.")</script>';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Change Password</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <script>
    function checkpass() {
        if (document.changepassword.newpassword.value !== document.changepassword.confirmpassword.value) {
            alert('New Password and Confirm Password do not match.');
            document.changepassword.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-xl-12"><div class="page-title-box">
            <h4 class="page-title float-left">Change Password</h4><div class="clearfix"></div>
        </div></div></div>
        <div class="row"><div class="col-12"><div class="card-box">
            <h4 class="header-title m-t-0 m-b-30">Change Password</h4>
            <form name="changepassword" method="post" onsubmit="return checkpass();">
                <div class="form-group row">
                    <label class="col-2 col-form-label">Current Password</label>
                    <div class="col-10"><input class="form-control" type="password" name="currentpassword" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-2 col-form-label">New Password</label>
                    <div class="col-10"><input class="form-control" type="password" name="newpassword" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-2 col-form-label">Confirm Password</label>
                    <div class="col-10"><input class="form-control" type="password" name="confirmpassword" required></div>
                </div>
                <div class="form-group row">
                    <div class="col-10 offset-2">
                        <button type="submit" name="submit" class="btn btn-primary">Change Password</button>
                    </div>
                </div>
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
