<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']) == 0) { header('location:logout.php'); exit(); }

// Update status
if (isset($_POST['submit'])) {
    $cid    = intval($_GET['editid']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $q1     = mysqli_query($con, "INSERT INTO tblcouriertracking(CourierId,remark,status) VALUES ('$cid','$remark','$status')");
    $q2     = mysqli_query($con, "UPDATE tblcourier SET Status='$status' WHERE ID='$cid'");
    if ($q1 && $q2) {
        echo '<script>alert("Remark and Status has been updated.")</script>';
        echo "<script>window.location.href='view-courier.php?editid=$cid'</script>";
    } else {
        echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}

// Delete single history record
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $ctid = intval($_GET['ctid']);
    $cid  = intval($_GET['cid']);
    $q    = mysqli_query($con, "DELETE FROM tblcouriertracking WHERE ID='$ctid'");
    if ($q) {
        echo "<script>alert('Parcel History deleted successfully.');</script>";
        echo "<script>window.location.href='view-courier.php?editid=$cid';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Parcel Details</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <style>
        .section-divider { border-top: 2px solid #C8A951; margin: 28px 0 18px 0; }
        .section-heading { font-size: 15px; font-weight: bold; color: #0A3D3D; margin-bottom: 12px; }
        .parcel-header-box {
            background: #f8f0ff;
            border-left: 4px solid #C8A951;
            border-radius: 4px;
            padding: 14px 18px;
            margin-bottom: 20px;
        }
        .th-purple { background: #C8A951 !important; color: #fff !important; }
        .th-navy   { background: #0A3D3D !important; color: #fff !important; }
        .th-staff  { background: #f8f0ff; }
        .th-recip  { background: #e8f0fe; }
        .highlight-row { background: #fffde7 !important; }
    </style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
    <div class="row"><div class="col-12"><div class="card-box">

    <?php
    $cid = intval($_GET['editid']);
    $ret = mysqli_query($con, "SELECT * FROM tblcourier WHERE ID='$cid'");
    $row = mysqli_fetch_array($ret);

    if ($row) {
        $status = $row['Status'];
        if ($status == '' || $status === null)
            $badgeHtml = '<span class="badge badge-danger">New</span>';
        elseif ($status == 'Parcel Pickup')
            $badgeHtml = '<span class="badge badge-warning">Parcel Pickup</span>';
        elseif ($status == 'Delivered')
            $badgeHtml = '<span class="badge badge-primary">Not Yet Pickup</span>';
        else
            $badgeHtml = '<span class="badge badge-secondary">'.htmlspecialchars($status).'</span>';
    ?>

    <!-- ── Parcel Header ─────────────────────────────────────────── -->
    <div class="parcel-header-box">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1" style="color:#0A3D3D;">
                    <i class="zmdi zmdi-label"></i> Parcel Details
                </h4>
                <p class="mb-1">
                    <strong>Tracking Number:</strong>
                    <span style="color:#C8A951;font-size:16px;font-weight:bold;">
                        <?php echo htmlspecialchars($row['TrackNumber']); ?>
                    </span>
                </p>
                <p class="mb-0">
                    <strong>Parcel Date:</strong>
                    <?php echo date('d M Y, h:i A', strtotime($row['CourierDate'])); ?>
                    <?php if (!empty($row['CourierCompany'])): ?>
                    &nbsp;&nbsp;<strong>Courier:</strong>
                    <?php echo htmlspecialchars($row['CourierCompany']); ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-4 text-right">
                <strong>Status:</strong> <?php echo $badgeHtml; ?>
            </div>
        </div>
    </div>

    <!-- ── Staff & Recipient ──────────────────────────────────────── -->
    <div class="row">
        <div class="col-md-6">
            <h5 class="section-heading"><i class="zmdi zmdi-account"></i> Staff Details</h5>
            <table class="table table-bordered table-sm">
                <tr><th class="th-staff" style="width:42%;">Staff ID</th>
                    <td><?php echo $row['SenderID'] ? htmlspecialchars($row['SenderID']) : '<span class="text-muted">—</span>'; ?></td></tr>
                <tr><th class="th-staff">Name</th>
                    <td><?php echo $row['SenderName'] ? htmlspecialchars($row['SenderName']) : '<span class="text-muted">—</span>'; ?></td></tr>
                <tr><th class="th-staff">Contact Number</th>
                    <td><?php echo $row['SenderContactnumber'] ? htmlspecialchars($row['SenderContactnumber']) : '<span class="text-muted">—</span>'; ?></td></tr>
                <tr><th class="th-staff">Position</th>
                    <td><?php echo $row['SenderPosition'] ? htmlspecialchars($row['SenderPosition']) : '<span class="text-muted">—</span>'; ?></td></tr>
            </table>
        </div>
        <div class="col-md-6">
            <h5 class="section-heading"><i class="zmdi zmdi-account-box"></i> Recipient Details</h5>
            <table class="table table-bordered table-sm">
                <tr><th class="th-recip" style="width:42%;">Name</th>
                    <td><?php echo $row['RecipientName'] ? htmlspecialchars($row['RecipientName']) : '<span class="text-muted">—</span>'; ?></td></tr>
                <tr><th class="th-recip">Contact Number</th>
                    <td><?php echo $row['RecipientContactnumber'] ? htmlspecialchars($row['RecipientContactnumber']) : '<span class="text-muted">—</span>'; ?></td></tr>
                <tr><th class="th-recip">Room Number</th>
                    <td><?php echo $row['RecipientRoom'] ? htmlspecialchars($row['RecipientRoom']) : '<span class="text-muted">—</span>'; ?></td></tr>
            </table>
        </div>
    </div>

    <!-- ── Parcel History ────────────────────────────────────────── -->
    <?php
    $ret1  = mysqli_query($con, "SELECT * FROM tblcouriertracking WHERE CourierId='$cid' ORDER BY StatusDate DESC");
    $count = mysqli_num_rows($ret1);
    if ($count > 0) { ?>
    <div class="section-divider"></div>
    <h5 class="section-heading"><i class="zmdi zmdi-time-restore"></i> Parcel History</h5>
    <table class="table table-bordered table-striped table-sm">
        <thead>
            <tr>
                <th class="th-navy" style="width:5%;">#</th>
                <th class="th-navy">Remark</th>
                <th class="th-navy" style="width:15%;">Status</th>
                <th class="th-navy" style="width:22%;">Date &amp; Time</th>
                <th class="th-navy" style="width:10%;">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $cnt = 1; while ($row1 = mysqli_fetch_array($ret1)) {
            $s = $row1['status'];
            if ($s == '' || $s === null) $b = '<span class="badge badge-danger">New</span>';
            elseif ($s == 'Parcel Pickup') $b = '<span class="badge badge-warning">Parcel Pickup</span>';
            elseif ($s == 'Delivered') $b = '<span class="badge badge-primary">Not Yet Pickup</span>';
            else $b = '<span class="badge badge-secondary">'.htmlspecialchars($s).'</span>';
        ?>
        <tr>
            <td><?php echo $cnt; ?></td>
            <td><?php echo htmlspecialchars($row1['remark']); ?></td>
            <td><?php echo $b; ?></td>
            <td><?php echo date('d M Y, h:i A', strtotime($row1['StatusDate'])); ?></td>
            <td>
                <a href="view-courier.php?action=delete&ctid=<?php echo $row1['ID']; ?>&cid=<?php echo $cid; ?>"
                    onclick="return confirm('Delete this history record?');"
                    class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php $cnt++; } ?>
        </tbody>
    </table>
    <?php } ?>

    <!-- ── Update Status Button ──────────────────────────────────── -->
    <?php if ($status == '' || $status === null || $status == 'Delivered') { ?>
    <div class="d-flex justify-content-center mt-3 mb-2">
        <button class="btn btn-primary px-4" data-toggle="modal" data-target="#updateStatusModal">
            <i class="zmdi zmdi-edit"></i> Update Status
        </button>
    </div>
    <?php } ?>

    <!-- ── Staff Management Table ────────────────────────────────── -->
    <div class="section-divider"></div>
    <h5 class="section-heading">
        <i class="zmdi zmdi-accounts"></i> Staff Details
        <small class="text-muted ml-2" style="font-size:12px;font-weight:normal;">
            All registered staff &nbsp;|&nbsp;
            <span style="background:#fffde7;padding:1px 6px;border-radius:3px;
                border:1px solid #ffe082;font-size:11px;">Yellow = Staff who registered this parcel</span>
        </small>
    </h5>
    <table id="staffTable" class="table table-bordered table-hover table-sm">
        <thead>
            <tr>
                <th class="th-purple" style="width:5%;">No.</th>
                <th class="th-purple" style="width:12%;">Staff ID</th>
                <th class="th-purple">Staff Name</th>
                <th class="th-purple" style="width:18%;">Mobile Number</th>
                <th class="th-purple">Position</th>
                <th class="th-purple" style="width:10%;">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $staffResult = mysqli_query($con, "SELECT * FROM tblstaff ORDER BY StaffID ASC");
        $sno = 1;
        while ($srow = mysqli_fetch_array($staffResult)) {
            $isRegistrar = ($srow['StaffID'] == $row['SenderID']);
            $activeLabel = $srow['status'] == '1'
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-danger">Inactive</span>';
            $rowClass = $isRegistrar ? 'class="highlight-row"' : '';
        ?>
        <tr <?php echo $rowClass; ?>>
            <td><?php echo $sno; ?></td>
            <td><strong><?php echo htmlspecialchars($srow['StaffID']); ?></strong></td>
            <td><?php echo htmlspecialchars($srow['StaffName']); ?></td>
            <td><?php echo htmlspecialchars($srow['StaffMobilenumber']); ?></td>
            <td><?php echo htmlspecialchars($srow['StaffPosition']); ?></td>
            <td><?php echo $activeLabel; ?></td>
        </tr>
        <?php $sno++; } ?>
        </tbody>
    </table>

    <!-- ── Back Button ───────────────────────────────────────────── -->
    <div class="mt-3">
        <a href="parcel-management.php" class="btn btn-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Parcel List
        </a>
    </div>

    <?php } else { ?>
    <p class="text-muted">No parcel details found.</p>
    <?php } ?>

    </div></div></div>
    <?php include_once('includes/footer.php'); ?>
    </div></div></div>

    <!-- ── Update Status Modal ───────────────────────────────────── -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background:#0A3D3D;">
                    <h5 class="modal-title" style="color:#fff;">
                        <i class="zmdi zmdi-edit"></i> Update Parcel Status
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" style="color:#fff;">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="post" action="view-courier.php?editid=<?php echo $cid; ?>">
                    <div class="modal-body">
                        <div class="form-group">
                            <label><strong>Remark</strong></label>
                            <textarea class="form-control" name="remark" rows="3"
                                placeholder="e.g. Parcel ready for collection at counter" required></textarea>
                        </div>
                        <div class="form-group">
                            <label><strong>New Status</strong></label>
                            <select class="form-control" name="status" required>
                                <?php if (isset($status) && $status == 'Delivered') { ?>
                                <option value="Parcel Pickup">Parcel Pickup</option>
                                <?php } else { ?>
                                <option value="Delivered">Not Yet Pickup</option>
                                <option value="Parcel Pickup">Parcel Pickup</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="zmdi zmdi-check"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#staffTable').DataTable({
            "paging":    false,
            "searching": false,
            "info":      false,
            "ordering":  true
        });
        $('.dropdown-toggle').dropdown();
    });
    </script>
</div>
</body>
</html>