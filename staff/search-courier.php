<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $cid = intval($_GET['cid']);
    $q   = mysqli_query($con, "DELETE FROM tblcourier WHERE ID='$cid'");
    if ($q) {
        mysqli_query($con, "DELETE FROM tblcouriertracking WHERE CourierId='$cid'");
        echo "<script>alert('Parcel Record deleted successfully.');</script>";
        echo "<script>document.location='search-courier.php';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}

$result   = null;
$searched = false;
if (isset($_POST['search'])) {
    $searched = true;
    $sdata    = mysqli_real_escape_string($con, trim($_POST['searchdata']));
    $result   = mysqli_query($con, "SELECT * FROM tblcourier WHERE
        TrackNumber LIKE '$sdata%' OR SenderName LIKE '$sdata%' OR
        SenderContactnumber LIKE '$sdata%' OR RecipientName LIKE '$sdata%' OR
        RecipientContactnumber LIKE '$sdata%'");
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Search Parcel</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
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
            <h4 class="m-t-0 header-title">Search Parcel</h4>
            <p class="text-muted">Search by Tracking Number / Staff Name / Staff Contact / Recipient Name / Recipient Contact</p>
            <hr>
            <form name="search" method="post">
                <div class="form-group">
                    <input type="text" class="form-control" name="searchdata" required
                        value="<?php echo isset($_POST['searchdata']) ? htmlspecialchars($_POST['searchdata']) : ''; ?>"
                        placeholder="Enter search term...">
                </div>
                <div class="form-group row">
                    <div class="col-10">
                        <p style="text-align:center;">
                            <button type="submit" name="search" class="btn btn-primary">Search</button>
                        </p>
                    </div>
                </div>
            </form>

            <?php if ($searched) { ?>
            <table id="datatable" class="table table-bordered dt-responsive nowrap">
                <thead><tr>
                    <th>No.</th><th>Tracking Number</th><th>Staff Name</th>
                    <th>Recipient Name</th><th>Status</th><th>Date</th><th>Action</th>
                </tr></thead>
                <tbody>
                <?php $cnt=1; $found=false;
                while ($row = mysqli_fetch_array($result)) {
                    $found = true;
                    $st = $row['Status'];
                    if ($st==''||$st===null) $b='<span class="badge badge-danger">New</span>';
                    elseif ($st=='Parcel Pickup') $b='<span class="badge badge-warning">Parcel Pickup</span>';
                    elseif ($st=='Delivered') $b='<span class="badge badge-primary">Not Yet Pickup</span>';
                    else $b='<span class="badge badge-secondary">'.htmlspecialchars($st).'</span>';
                ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlspecialchars($row['TrackNumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['SenderName']); ?></td>
                    <td><?php echo htmlspecialchars($row['RecipientName']); ?></td>
                    <td><?php echo $b; ?></td>
                    <td><?php echo $row['CourierDate']; ?></td>
                    <td>
                        <a href="view-courier.php?editid=<?php echo $row['ID']; ?>" class="btn btn-primary btn-sm">View Details</a>
                        <a href="search-courier.php?action=delete&cid=<?php echo $row['ID']; ?>"
                            onclick="return confirm('Delete this parcel?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php $cnt++; }
                if (!$found) echo '<tr><td colspan="7" class="text-center">No records found.</td></tr>'; ?>
                </tbody>
            </table>
            <?php } ?>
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
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function(){
        <?php if ($searched): ?> $('#datatable').DataTable({"ordering":false}); <?php endif; ?>
        $('.dropdown-toggle').dropdown();
    });
    </script>
</div>
</body>
</html>