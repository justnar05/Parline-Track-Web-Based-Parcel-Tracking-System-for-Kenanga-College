<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']) == 0) { header('location:logout.php'); exit(); }

if (isset($_POST['submit'])) {
    $tracknumber    = mysqli_real_escape_string($con, trim($_POST['tracknumber']));
    $senderid       = mysqli_real_escape_string($con, $_POST['senderid']);
    $sendername     = mysqli_real_escape_string($con, $_POST['sendername']);
    $sendercontnum  = mysqli_real_escape_string($con, $_POST['sendercontactnumber']);
    $senderposition = mysqli_real_escape_string($con, $_POST['senderposition']);
    $recname        = mysqli_real_escape_string($con, $_POST['recipientname']);
    $reccontact     = mysqli_real_escape_string($con, $_POST['recipientcontactnumber']);
    $recroom        = mysqli_real_escape_string($con, $_POST['recipientroom']);
    $rectype        = mysqli_real_escape_string($con, $_POST['recipienttype'] ?? '');
    $reccategory    = mysqli_real_escape_string($con, $_POST['recipientcategory'] ?? '');
    $recgender      = mysqli_real_escape_string($con, $_POST['recipientgender'] ?? '');
    $status         = '';

    // Check duplicate
    $check = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblcourier WHERE TrackNumber='$tracknumber'"));
    if ($check > 0) {
        echo '<script>alert("The tracking number already exists in the database.")</script>';
    } else {
        $q = mysqli_query($con, "INSERT INTO tblcourier
            (TrackNumber,SenderID,SenderName,SenderContactnumber,SenderPosition,
             RecipientName,RecipientContactnumber,RecipientRoom,Status,
             RecipientType,RecipientCategory,RecipientGender)
             VALUES ('$tracknumber','$senderid','$sendername','$sendercontnum','$senderposition',
             '$recname','$reccontact','$recroom','$status',
             '$rectype','$reccategory','$recgender')");
        if ($q) {
            echo '<script>alert("Parcel Detail has been added.")</script>';
            echo "<script>window.location.href='add-courierdetail.php'</script>";
        } else {
            echo '<script>alert("Something Went Wrong. Please try again")</script>';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Add Parcel</title>
    <link rel="icon" href="assets/images/users/favicon.ico" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="assets/js/modernizr.min.js"></script>
    <style>
        .req { color:red; font-weight:bold; }
        .form-label { font-weight:500; }
    </style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">
        <div class="row"><div class="col-xl-12">
            <div class="page-title-box">
                <h4 class="page-title float-left">Add Parcel</h4>
                <div class="clearfix"></div>
            </div>
        </div></div>
        <div class="row"><div class="col-12"><div class="card-box">
            <form method="post" action="">
                <div class="row">
                    <!-- Staff Detail -->
                    <div class="col-xl-6">
                        <h4 class="header-title m-t-0 m-b-20" style="color:#0A5C5C;">Staff Detail</h4>
                        <div class="form-group">
                            <label class="form-label">Staff ID <span class="req">*</span></label>
                            <input type="text" class="form-control" id="senderID" name="senderid"
                                maxlength="20" placeholder="Enter Staff ID" required
                                oninvalid="this.setCustomValidity('Staff ID is required')"
                                oninput="this.setCustomValidity('')">
                            <small class="text-muted">Type Staff ID to auto-fill details.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Staff Name <span class="req">*</span></label>
                            <input type="text" class="form-control" id="staffNameField" name="sendername" required
                                oninvalid="this.setCustomValidity('Staff name is required')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" id="staffContactField"
                                name="sendercontactnumber" maxlength="15" pattern="[0-9]+">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Position <span class="req">*</span></label>
                            <input type="text" class="form-control" id="staffPositionField"
                                name="senderposition" required
                                oninvalid="this.setCustomValidity('Position is required')"
                                oninput="this.setCustomValidity('')">
                        </div>
                    </div>

                    <!-- Recipient Detail -->
                    <div class="col-xl-6">
                        <h4 class="header-title m-t-0 m-b-20" style="color:#0A3D3D;">Recipient Detail</h4>
                        <div class="form-group">
                            <label class="form-label">Tracking Number <span class="req">*</span></label>
                            <input type="text" class="form-control" id="TrackNumber" name="tracknumber"
                                maxlength="25" required
                                placeholder="Enter tracking number from parcel label"
                                oninvalid="this.setCustomValidity('Please enter the tracking number')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Recipient Name <span class="req">*</span></label>
                            <input type="text" class="form-control" name="recipientname" required
                                oninvalid="this.setCustomValidity('Recipient name is required')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Recipient Contact Number <span class="req">*</span></label>
                            <input type="text" class="form-control" name="recipientcontactnumber"
                                maxlength="15" pattern="[0-9]+" required
                                placeholder="e.g. 0112345678"
                                oninvalid="this.setCustomValidity('Contact number is required (numbers only)')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Room Number <span class="req">*</span></label>
                            <input type="text" class="form-control" name="recipientroom"
                                placeholder="e.g. B2-101" required
                                oninvalid="this.setCustomValidity('Room number is required')"
                                oninput="this.setCustomValidity('')">
                        </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <p class="text-muted" style="font-size:12px;">
                            Fields marked with <span class="req">*</span> are required
                        </p>
                        <button type="submit" name="submit" class="btn btn-primary px-5">Submit</button>
                        <a href="parcel-management.php" class="btn btn-secondary ml-2">Cancel</a>
                    </div>
                </div>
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
    <script>
    $(document).ready(function () {
        // Auto-fill staff info
        $('#senderID').on('change', function () {
            var staffID = $(this).val();
            if (!staffID) return;
            $.ajax({
                url: 'get_staff_info.php',
                method: 'POST',
                data: { staffID: staffID },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        $('#staffNameField').val(response.StaffName);
                        $('#staffContactField').val(response.StaffMobilenumber);
                        $('#staffPositionField').val(response.StaffPosition);
                        $('#TrackNumber').focus();
                    } else {
                        alert('Staff ID not found. Please enter details manually.');
                    }
                },
                error: function () { alert('Error fetching staff information.'); }
            });
        });

        $('.dropdown-toggle').dropdown();
    });
    </script>
</div>
</body>
</html>