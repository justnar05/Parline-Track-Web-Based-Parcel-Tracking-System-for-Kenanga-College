<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_POST['submit'])) {
    $pagetitle = mysqli_real_escape_string($con, $_POST['pagetitle']);
    $pagedes   = mysqli_real_escape_string($con, $_POST['pagedes']);
    $email     = mysqli_real_escape_string($con, $_POST['email']);
    $phonenum  = mysqli_real_escape_string($con, $_POST['phonenum']);
    $q = mysqli_query($con, "UPDATE tblpage SET PageTitle='$pagetitle',PageDescription='$pagedes',Email='$email',MobileNumber='$phonenum' WHERE PageType='contactus'");
    if ($q) echo '<script>alert("Contact Us has been updated.")</script>';
    else     echo '<script>alert("Something Went Wrong.")</script>';
}
?>
<!doctype html><html lang="en"><head>
<title>Parline Track | Contact Us</title>
<link rel="icon" href="assets/images/users/favicon.ico">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<script src="assets/js/modernizr.min.js"></script>
</head><body class="fixed-left"><div id="wrapper">
<?php include_once('includes/header.php'); ?>
<?php include_once('includes/leftbar.php'); ?>
<div class="content-page"><div class="content"><div class="container-fluid">
<div class="row"><div class="col-md-12"><div class="card-box">
<h4 class="header-title m-t-0 m-b-30">Contact Us</h4>
<form name="addbranch" method="post">
<?php $ret=mysqli_query($con,"SELECT * FROM tblpage WHERE PageType='contactus'");
while($row=mysqli_fetch_array($ret)){ ?>
<div class="form-group row"><label class="col-2 col-form-label">Page Title</label><div class="col-10"><input type="text" name="pagetitle" class="form-control" required value="<?php echo htmlspecialchars($row['PageTitle']); ?>"></div></div>
<div class="form-group row"><label class="col-2 col-form-label">Address</label><div class="col-10"><textarea class="form-control" name="pagedes" rows="3"><?php echo htmlspecialchars($row['PageDescription']); ?></textarea></div></div>
<div class="form-group row"><label class="col-2 col-form-label">Email</label><div class="col-10"><input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($row['Email']); ?>"></div></div>
<div class="form-group row"><label class="col-2 col-form-label">Contact No</label><div class="col-10"><input type="text" name="phonenum" class="form-control" required value="<?php echo htmlspecialchars($row['MobileNumber']); ?>" maxlength="15"></div></div>
<?php } ?>
<div class="form-group row"><div class="col-10 offset-2"><button type="submit" name="submit" class="btn btn-primary">Update</button></div></div>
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
</div></body></html>
