<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>
<!doctype html>
<html lang="en">
<head>
  <title>Parline Track | Track Parcel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="css/aos.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .site-section { padding-top: 20px !important; }
    .tracking-result { margin-top: 10px; }
    .opening-times { border: 2px solid #000; padding: 15px; margin: 20px 0; background-color: #f0f0f0; text-align: center; }
    .opening-times h4 { text-align: center; color: #333; margin-bottom: 15px; }
    .opening-times .day { font-weight: bold; margin-bottom: 5px; }
    .opening-times .time { margin-bottom: 10px; }
    .tracking-details h4 { margin-bottom: 10px; }
    .card { margin-bottom: 15px; }
    .invalid-tracking { margin-top: 20px; margin-bottom: 30px; padding: 15px; }
    @media screen and (max-width: 768px) {
      .site-section { padding-top: 50px !important; }
      .site-footer { display: none !important; }
    }
  </style>
</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
<div id="overlayer"></div>
<div class="site-wrap" id="home-section">
  <div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
      <div class="site-mobile-menu-close mt-3"><span class="icon-close2 js-menu-toggle"></span></div>
    </div>
    <div class="site-mobile-menu-body"></div>
  </div>

  <?php include_once('includes/header.php'); ?>

  <div class="site-section bg-light" id="pricing-section">
    <div class="container">
      <div class="row text-left tracking-result">
        <?php
        if (isset($_POST['searchdata'])) {
            $searchdata = mysqli_real_escape_string($con, $_POST['searchdata']);
            $ret = mysqli_query($con, "SELECT * FROM tblcourier WHERE TrackNumber='$searchdata'");
            $num = mysqli_num_rows($ret);
            if ($num > 0) {
                while ($row = mysqli_fetch_array($ret)) {
        ?>
                <div class="col-lg-12 tracking-details">
                  <h4 align="center" style="color:Blue">Tracking Number : <?php echo htmlspecialchars($searchdata); ?> Details</h4>
                  <hr>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                  <div class="card h-100">
                    <div class="card-body">
                      <h4 class="card-title" align="center" style="color:#C8A951">Staff</h4>
                      <hr>
                      <table border="1" width="100%" style="text-align:center;">
                        <tr><th>Staff Name</th><td><?php echo htmlspecialchars($row['SenderName']); ?></td></tr>
                        <tr><th>Staff Contact</th><td><?php echo htmlspecialchars($row['SenderContactnumber']); ?></td></tr>
                        <tr><th>Staff Position</th><td><?php echo htmlspecialchars($row['SenderPosition']); ?></td></tr>
                      </table>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                  <div class="card h-100">
                    <div class="card-body">
                      <h4 class="card-title" align="center" style="color:#C8A951">Recipient</h4>
                      <hr>
                      <table border="1" width="100%" style="text-align:center;">
                        <tr><th>Recipient Name</th><td><?php echo htmlspecialchars($row['RecipientName']); ?></td></tr>
                        <tr><th>Recipient Contact</th><td><?php echo htmlspecialchars($row['RecipientContactnumber']); ?></td></tr>
                        <tr><th>Room Number</th><td><?php echo htmlspecialchars($row['RecipientRoom']); ?></td></tr>
                      </table>
                    </div>
                  </div>
                </div>

                <?php
                $cid = $row['ID'];
                $ret2 = mysqli_query($con, "SELECT remark, status, StatusDate FROM tblcouriertracking WHERE CourierId='$cid'");
                $num2 = mysqli_num_rows($ret2);
                if ($num2 > 0) {
                ?>
                  <div class="col-lg-12 col-md-6 mb-4">
                    <div class="card h-100">
                      <div class="card-body">
                        <h4 class="card-title" align="center" style="color:blue">Tracking History</h4>
                        <hr>
                        <table border="1" width="100%" style="text-align:center;">
                          <tr><th>Date / Time</th><th>Status</th><th>Remark</th></tr>
                          <?php
                          $delivered = false; $parcelPickedUp = false; $deliveryDate = null;
                          while ($row2 = mysqli_fetch_array($ret2)) {
                            if ($row2['status'] === 'Delivered') { $delivered = true; $deliveryDate = $row2['StatusDate']; }
                            if ($row2['status'] === 'Parcel Pickup') { $parcelPickedUp = true; }
                          ?>
                          <tr>
                            <td><?php echo date('d-m-Y H:i:s', strtotime($row2['StatusDate'])); ?></td>
                            <td><?php
    $s = $row2['status'];
    if ($s == '' || $s === null) echo '<span class="badge badge-danger">New</span>';
    elseif ($s == 'Delivered') echo '<span class="badge badge-primary">Not Yet Pickup</span>';
    elseif ($s == 'Parcel Pickup') echo '<span class="badge badge-success">Parcel Pickup</span>';
    else echo htmlspecialchars($s);
    ?></td>
                            <td><?php echo htmlspecialchars($row2['remark']); ?></td>
                          </tr>
                          <?php } ?>
                        </table>
                        <?php if ($delivered && !$parcelPickedUp && $deliveryDate) {
                            $pickupDeadline = date('d-m-Y', strtotime($deliveryDate . ' +14 days')); ?>
                          <h4 align="center" style="color:red"><br>Please collect your parcel before or on <?php echo $pickupDeadline; ?></h4>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                <?php
                } else { ?>
                  <h4 align="center" style="color:red">Parcel Cannot Be Picked Up Yet</h4>
                <?php } } // end while
            } else { ?>
              <div class="col-lg-12">
                <div class="invalid-tracking">
                  <h4 align="center" style="color:red">Invalid Tracking Number</h4>
                </div>
              </div>
            <?php } } // end if POST ?>

        <!-- Opening Hours - always shown -->
        <div class="col-lg-12 col-md-12 mb-4">
          <div class="opening-times">
            <h4>KENANGA PARCEL HUB &mdash; OPENING HOURS</h4>
            <div style="font-size:15px;color:#555;line-height:2.2;text-align:left;display:inline-block;">
              <div><b>Mon – Thu:</b> &nbsp;8:00 AM – 12:00 PM &nbsp;|&nbsp; Break: 12:00 PM – 2:00 PM &nbsp;|&nbsp; 2:00 PM – 5:00 PM</div>
              <div><b>Friday:</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;8:00 AM – 11:30 AM &nbsp;|&nbsp; Break: 11:30 AM – 2:15 PM &nbsp;|&nbsp; 2:15 PM – 5:00 PM</div>
              <div><b>Sat – Sun:</b> &nbsp;&nbsp;<span style="color:red;font-weight:bold;">Closed</span></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include_once('includes/footer.php'); ?>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.sticky.js"></script>
<script src="js/jquery.waypoints.min.js"></script>
<script src="js/jquery.animateNumber.min.js"></script>
<script src="js/jquery.fancybox.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/aos.js"></script>
<script src="js/main.js"></script>
</body>
</html>