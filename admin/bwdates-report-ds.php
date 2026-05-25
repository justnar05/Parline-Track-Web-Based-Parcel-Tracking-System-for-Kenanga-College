<?php
session_start(); error_reporting(0); include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }
?>
<!doctype html><html lang="en"><head>
<title>Parline Track | Report</title>
<link rel="icon" href="assets/images/users/favicon.ico">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<script src="assets/js/modernizr.min.js"></script>
</head><body class="fixed-left"><div id="wrapper">
<?php include_once('includes/header.php'); ?>
<?php include_once('includes/leftbar.php'); ?>
<div class="content-page"><div class="content"><div class="container-fluid">
<div class="row"><div class="col-xl-12"><div class="page-title-box"><h4 class="page-title float-left">Report</h4><div class="clearfix"></div></div></div></div>
<div class="row"><div class="col-12"><div class="card-box">
<h4 class="header-title m-t-0 m-b-30">Between Dates</h4>
<form name="bwdatesreport" action="bwdates-reports-details.php" method="post">
<div class="form-group row"><label for="fromdate" class="col-2 col-form-label">From Date</label><div class="col-10"><input class="form-control" type="date" id="fromdate" name="fromdate" required></div></div>
<div class="form-group row"><label for="todate" class="col-2 col-form-label">To Date</label><div class="col-10"><input class="form-control" type="date" id="todate" name="todate" required></div></div>
<div class="form-group row"><label class="col-2 col-form-label">Request Type</label><div class="col-10">
<input type="radio" name="requesttype" value="total" checked> Total Parcel &nbsp;
<input type="radio" name="requesttype" value="new"> New Parcel &nbsp;
<input type="radio" name="requesttype" value="delivered"> Not Yet Pickup &nbsp;
<input type="radio" name="requesttype" value="pickup"> Parcel Pickup
</div></div>
<div class="form-group row"><div class="col-10"><p style="text-align:left;"><button type="submit" name="submit" class="btn btn-primary">Submit</button></p></div></div>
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
</div><script>$(document).ready(function(){ $(".dropdown-toggle").dropdown(); });</script>
</body></html>