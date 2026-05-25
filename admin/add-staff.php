<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_POST['submit'])) {
    // Auto-generate Staff ID: KGN + next 3-digit number
    $lastRow = mysqli_fetch_assoc(mysqli_query($con, "SELECT StaffID FROM tblstaff WHERE StaffID LIKE 'KGN%' ORDER BY ID DESC LIMIT 1"));
    if ($lastRow) {
        $lastNum = intval(substr($lastRow['StaffID'], 3));
        $staffid = 'KGN' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $staffid = 'KGN001';
    }
    $staffname     = mysqli_real_escape_string($con, $_POST['staffname']);
    $smobnumber    = mysqli_real_escape_string($con, $_POST['mobilenumber']);
    $semail        = mysqli_real_escape_string($con, $_POST['email']);
    $spassword     = md5($_POST['password']);
    $staffposition = mysqli_real_escape_string($con, $_POST['staffposition']);
    $status        = 1;

    $q = $con->prepare("INSERT INTO tblstaff (StaffID,StaffName,StaffMobilenumber,StaffEmail,StaffPassword,StaffPosition,status) VALUES (?,?,?,?,?,?,?)");
    $q->bind_param("ssssssi", $staffid, $staffname, $smobnumber, $semail, $spassword, $staffposition, $status);
    if ($q->execute()) {
        echo '<script>alert("Staff Detail has been added.")</script>';
        echo "<script>window.location.href='add-staff.php'</script>";
    } else {
        echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
    $q->close();
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Add Staff</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <script>
    function checkstaffemail(va) {
        $.ajax({ type:"POST", url:"check_availability.php", data:'emailid='+va,
            success: function(data){ $("#chkeml").html(data); } });
    }
    </script>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-xl-12"><div class="page-title-box">
            <h4 class="page-title float-left">Add Staff</h4><div class="clearfix"></div>
        </div></div></div>
        <div class="row"><div class="col-md-12"><div class="card-box">
            <h4 class="header-title m-t-0 m-b-30">Staff Detail</h4>
            <form name="addbranch" method="post">
                <div class="form-group row">
                    <label class="col-2 col-form-label">Staff ID</label>
                    <div class="col-10">
                        <input class="form-control" type="text" id="autoStaffId"
                            placeholder="Auto-generated (e.g. KGN003)" readonly
                            style="background:#f0f4ff;color:#0A3D3D;font-weight:bold;">
                        <small class="text-muted">Staff ID is assigned automatically.</small>
                    </div>
                </div>
                <div class="form-group row"><label class="col-2 col-form-label">Staff Name</label><div class="col-10"><input class="form-control" type="text" name="staffname" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Mobile Number</label><div class="col-10"><input class="form-control" type="text" name="mobilenumber" maxlength="15" required pattern="[0-9]+"></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Email</label>
                    <div class="col-10">
                        <input class="form-control" type="email" onblur="checkstaffemail(this.value)" id="emailid" name="email" required>
                        <span id="chkeml"></span>
                    </div>
                </div>
                <div class="form-group row"><label class="col-2 col-form-label">Password</label><div class="col-10"><input class="form-control" type="password" name="password" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Position</label><div class="col-10"><input class="form-control" type="text" name="staffposition" value="Parcel Hub Staff" required></div></div>
                <div class="form-group row"><div class="col-10 offset-2"><button type="submit" name="submit" id="submit" class="btn btn-primary">Submit</button></div></div>
            </form>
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
