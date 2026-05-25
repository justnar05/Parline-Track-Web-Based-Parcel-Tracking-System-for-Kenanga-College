<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

$fromdate = $todate = $requesttype = '';
$reportData = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fromdate    = isset($_POST['fromdate']) ? mysqli_real_escape_string($con, $_POST['fromdate']) : '';
    $todate      = isset($_POST['todate'])   ? mysqli_real_escape_string($con, $_POST['todate'])   : '';
    $requesttype = isset($_POST['requesttype']) ? mysqli_real_escape_string($con, $_POST['requesttype']) : '';

    if (empty($fromdate) || empty($todate)) {
        $error = 'Please provide both From Date and To Date.';
    } elseif ($fromdate > $todate) {
        $error = 'From Date cannot be later than To Date.';
    } else {
        switch ($requesttype) {
            case 'total':
                $query = "SELECT * FROM tblcourier WHERE DATE(CourierDate) BETWEEN '$fromdate' AND '$todate'"; break;
            case 'new':
                $query = "SELECT * FROM tblcourier WHERE Status='' AND DATE(CourierDate) BETWEEN '$fromdate' AND '$todate'"; break;
            case 'delivered':
                $query = "SELECT * FROM tblcourier WHERE Status='Delivered' AND DATE(CourierDate) BETWEEN '$fromdate' AND '$todate'"; break;
            case 'pickup':
                $query = "SELECT * FROM tblcourier WHERE Status='Parcel Pickup' AND DATE(CourierDate) BETWEEN '$fromdate' AND '$todate'"; break;
            default:
                $error = 'Invalid Request Type.'; $query = '';
        }
        if (empty($error) && !empty($query)) {
            $result = mysqli_query($con, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) $reportData[] = $row;
            } else {
                $error = 'No records found for the selected criteria.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Report Results</title>
    <link rel="icon" href="assets/images/users/favicon.ico">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="assets/js/modernizr.min.js"></script>
    <style>@media print { .no-print { display:none !important; } }</style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-xl-12"><div class="page-title-box"><h4 class="page-title float-left">Report Results</h4><div class="clearfix"></div></div></div></div>

        <!-- Re-submit form -->
        <div class="row no-print"><div class="col-12"><div class="card-box">
            <h4 class="header-title m-t-0 m-b-30">Between Dates</h4>
            <form name="bwdatesreport" action="bwdates-reports-details.php" method="post">
                <div class="form-group row"><label class="col-2 col-form-label">From Date</label><div class="col-10"><input class="form-control" type="date" name="fromdate" value="<?php echo htmlspecialchars($fromdate); ?>" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">To Date</label><div class="col-10"><input class="form-control" type="date" name="todate" value="<?php echo htmlspecialchars($todate); ?>" required></div></div>
                <div class="form-group row"><label class="col-2 col-form-label">Request Type</label><div class="col-10">
                    <input type="radio" name="requesttype" value="total" <?php echo $requesttype=='total'?'checked':''; ?>> Total Parcel &nbsp;
                    <input type="radio" name="requesttype" value="new" <?php echo $requesttype=='new'?'checked':''; ?>> New Parcel &nbsp;
                    <input type="radio" name="requesttype" value="delivered" <?php echo $requesttype=='delivered'?'checked':''; ?>> Not Yet Pickup &nbsp;
                    <input type="radio" name="requesttype" value="pickup" <?php echo $requesttype=='pickup'?'checked':''; ?>> Parcel Pickup
                </div></div>
                <div class="form-group row"><div class="col-10"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div>
            </form>
        </div></div></div>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error)) { ?>
        <div class="row"><div class="col-12"><div class="card-box">
            <h5 align="center" style="color:blue">Report of <?php echo ucfirst($requesttype); ?> Parcel from <?php echo htmlspecialchars($fromdate); ?> to <?php echo htmlspecialchars($todate); ?></h5>
            <hr>
            <div class="mb-3 no-print">
                <button onclick="window.print();" class="btn btn-success"><i class="zmdi zmdi-print"></i> Print All Reports</button>
            </div>
            <table id="datatable" class="table table-bordered dt-responsive nowrap">
                <thead><tr><th>No.</th><th>Tracking Number</th><th>Staff Name</th><th>Recipient Name</th><th>Status</th><th>Parcel Date</th><th class="no-print">Action</th></tr></thead>
                <tbody>
                <?php $cnt=1; foreach ($reportData as $row) {
                    $st = $row['Status'];
                    if ($st=='') $b='<span class="badge bg-danger">New</span>';
                    elseif ($st=='Parcel Pickup') $b='<span class="badge bg-warning">Parcel Pickup</span>';
                    elseif ($st=='Delivered') $b='<span class="badge badge-warning">Not Yet Pickup</span>';
                    else $b='<span class="badge bg-secondary">'.htmlspecialchars($st).'</span>';
                ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row['TrackNumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['SenderName']); ?></td>
                    <td><?php echo htmlspecialchars($row['RecipientName']); ?></td>
                    <td><?php echo $b; ?></td>
                    <td><?php echo htmlspecialchars($row['CourierDate']); ?></td>
                    <td class="no-print"><a href="view-courier.php?editid=<?php echo $row['ID']; ?>" class="btn btn-primary btn-sm" target="_blank">View Details</a></td>
                </tr>
                <?php $cnt++; } ?>
                </tbody>
            </table>
        </div></div></div>
        <?php } elseif ($_SERVER['REQUEST_METHOD'] == 'POST') { ?>
        <div class="row"><div class="col-12"><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div></div></div>
        <?php } ?>

        <?php include_once('includes/footer.php'); ?>
    </div></div></div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/detect.js"></script>
    <script src="assets/js/fastclick.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script>$(document).ready(function(){ $('#datatable').DataTable({"order":[[0,"asc"]]}); });</script>
</div>
<script>$(document).ready(function(){ $(".dropdown-toggle").dropdown(); });</script>
</body>
</html>