<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

$totalCount   = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblcourier"));
$pickupCount  = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblcourier WHERE Status='Parcel Pickup'"));
$balanceCount = $totalCount - $pickupCount;

$r1 = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) cnt FROM tblstaff"));
$staffTotal = $r1 ? (int)$r1['cnt'] : 0;
$r2 = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) cnt FROM tblcontact"));
$enquiryTotal = $r2 ? (int)$r2['cnt'] : 0;

function safeCount($con, $sql) {
    $r = mysqli_query($con, $sql);
    if (!$r) return 0;
    $row = mysqli_fetch_assoc($r);
    return (int)($row['cnt'] ?? 0);
}
$maleCount   = safeCount($con, "SELECT COUNT(*) cnt FROM tblcourier WHERE RecipientGender='Male'");
$femaleCount = safeCount($con, "SELECT COUNT(*) cnt FROM tblcourier WHERE RecipientGender='Female'");
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Admin Dashboard</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/dist/css/adminlte.min.css">
    <script src="https://adminlte.io/themes/v3/plugins/jquery/jquery.min.js"></script>
    <script src="https://adminlte.io/themes/v3/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://adminlte.io/themes/v3/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/modernizr.min.js"></script>
    <style>
        .small-box:hover{box-shadow:0 4px 14px rgba(0,0,0,.15);transition:all .3s}
        .small-box .icon{font-size:70px;top:20px}
        .pie-card{background:#fff;border-radius:8px;padding:16px;box-shadow:0 2px 8px rgba(0,0,0,.06);height:100%;margin-bottom:16px}
        .pie-title{font-size:13px;font-weight:600;color:#0A3D3D;margin-bottom:10px;text-align:center}
        .chart-wrap{position:relative;height:240px}
    </style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">

        <div class="row"><div class="col-xl-12">
            <div class="page-title-box">
                <h4 class="page-title float-left">Dashboard</h4>
                <div class="clearfix"></div>
            </div>
        </div></div>

        <!-- ── Row 1: Parcel Cards ── -->
        <div class="row">
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background:#0D6060;color:#343a40">
                    <div class="inner"><h3><?php echo $totalCount; ?></h3><p>Total Parcel</p></div>
                    <div class="icon"><i class="fas fa-boxes"></i></div>
                    <a href="parcel-management.php?tab=total" class="small-box-footer" style="color:#343a40">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background:#ffcb2e;color:#343a40">
                    <div class="inner"><h3><?php echo $pickupCount; ?></h3><p>Total Parcel Pickup</p></div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <a href="parcel-management.php?tab=pickup" class="small-box-footer" style="color:#343a40">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background:#ff6666;color:#343a40">
                    <div class="inner"><h3><?php echo $balanceCount; ?></h3><p>Balance (Not Yet Pickup)</p></div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <a href="parcel-management.php?tab=total" class="small-box-footer" style="color:#343a40">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- ── Row 2: Staff + Enquiry ── -->
        <div class="row">
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background:#d3f8e2;color:#343a40">
                    <div class="inner"><h3><?php echo $staffTotal; ?></h3><p>Total Staff</p></div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="manage-staff.php" class="small-box-footer" style="color:#343a40">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background:#f8d7da;color:#343a40">
                    <div class="inner"><h3><?php echo $enquiryTotal; ?></h3><p>Total Enquiry</p></div>
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <a href="manage-enquiry.php" class="small-box-footer" style="color:#343a40">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- ── College Info Banner ── -->
        <div class="row mt-2 mb-2">
            <div class="col-12">
                <div style="background:#E0F5F5;border-left:4px solid #C8A951;border-radius:6px;padding:10px 16px;">
                    <strong style="color:#0A3D3D;">Kenanga College Student Statistics</strong>
                    <span style="color:#666;font-size:12px;margin-left:10px;">Total: 475 students &nbsp;|&nbsp; Static reference data</span>
                </div>
            </div>
        </div>

        <!-- ── 2 Pie Charts ── -->
        <div class="row">
            <div class="col-md-6">
                <div class="pie-card">
                    <div class="pie-title">Student Category (Total: 475)</div>
                    <div class="chart-wrap"><canvas id="pie2"></canvas></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="pie-card">
                    <div class="pie-title">Gender Distribution</div>
                    <div class="chart-wrap"><canvas id="pie3"></canvas></div>
                </div>
            </div>
        </div>

        <?php include_once('includes/footer.php'); ?>
    </div></div></div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var opts = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { font: { size: 12 }, padding: 12 } } }
        };

        // Pie 2 — Student Category (hardcoded 450 total)
        new Chart(document.getElementById('pie2'), {
            type: 'pie',
            data: {
                labels: ['Palapes Darat (110)', 'Palapes Udara (90)', 'Suksis (150)', 'Foundation (120)', 'Civilian (5)'],
                datasets: [{ data: [110, 90, 150, 120, 5],
                    backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF'] }]
            },
            options: opts
        });

        // Pie 3 — Gender
        new Chart(document.getElementById('pie3'), {
            type: 'pie',
            data: {
                labels: ['Male (356)', 'Female (119)'],
                datasets: [{ data: [356, 119],
                    backgroundColor: ['#4472C4','#ED7D31'] }]
            },
            options: opts
        });
    });
    $(document).ready(function() { $('.dropdown-toggle').dropdown(); });
    </script>
</div>
</body>
</html>