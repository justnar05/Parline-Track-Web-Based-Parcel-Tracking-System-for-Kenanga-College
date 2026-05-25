<?php
include('includes/dbconnection.php');
session_start();
error_reporting(0);

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($con, $_POST['name']);
    $phone   = mysqli_real_escape_string($con, $_POST['phone']);
    $email   = mysqli_real_escape_string($con, $_POST['email']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $query   = mysqli_query($con, "INSERT INTO tblcontact(Name,MobileNumber,Email,Message) VALUES ('$name','$phone','$email','$message')");
    if ($query) {
        echo "<script>alert('Your message was sent successfully!');</script>";
        echo "<script>window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <title>Parline Track | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,700|Oswald:400,700" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="css/aos.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
</div>
<script>window.addEventListener("load",function(){document.querySelector(".loader").style.display="none";document.getElementById("overlayer").style.display="none";});</script>

<div class="site-wrap" id="home-section">
  <div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
      <div class="site-mobile-menu-close mt-3"><span class="icon-close2 js-menu-toggle"></span></div>
    </div>
    <div class="site-mobile-menu-body"></div>
  </div>

  <?php include_once('includes/header.php'); ?>

  <!-- HERO SECTION -->
  <div style="background:linear-gradient(135deg,#4DB8B8 0%,#C8A951 100%);padding:80px 0;min-height:92vh;display:flex;align-items:center;">
    <div class="container">
      <div class="row align-items-center">

        <!-- Left: text + search -->
        <div class="col-lg-6 mb-5 mb-lg-0">
          <h1 style="color:#fff;font-size:2.4rem;font-weight:800;line-height:1.2;margin-bottom:20px;">
            Parline Track &mdash;<br>Kenanga College, UNIMAS
          </h1>
          <p style="color:#fff;font-size:1.1rem;margin-bottom:32px;">
            Enter your tracking number below to check your parcel status at the Kenanga Parcel Hub.
          </p>
          <form action="track-parcel.php" name="search" method="post">
            <div class="input-group" style="max-width:500px;">
              <input type="text" class="form-control form-control-lg" name="searchdata"
                placeholder="Enter your tracking number"
                style="border-radius:6px 0 0 6px;border:none;height:52px;font-size:15px;">
              <div class="input-group-append">
                <input type="submit" name="search" class="btn btn-dark px-4"
                  value="Track Now" style="height:52px;border-radius:0 6px 6px 0;font-size:15px;font-weight:600;">
              </div>
            </div>
          </form>
        </div>

        <!-- Right: single image, no carousel lines -->
        <div class="col-lg-6 text-center">
          <div style="position:relative;display:inline-block;max-width:480px;width:100%;">
            <img src="images/cargo_delivery_big.jpg" alt="Kenanga Parcel Hub"
              style="width:100%;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,0.25);">
            <div style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);
              background:rgba(0,0,0,0.55);color:#fff;padding:6px 18px;border-radius:20px;
              font-size:13px;font-weight:600;white-space:nowrap;">
              Kenanga Parcel Hub
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- SERVICES CAROUSEL -->
  <div class="ftco-service-image-1 pb-5">
    <div class="container">
      <div class="owl-carousel owl-all">
        <div class="service text-center">
          <a href="javascript:void(0);"><img src="images/times.jpeg" alt="Image" class="img-fluid"></a>
          <div class="px-md-3">
            <h3><a href="javascript:void(0);">Time-Saving</a></h3>
            <p>Students no longer need to physically check the parcel room or wait at the signboard. Parline Track shows parcel status online instantly, saving time during busy academic schedules.</p>
          </div>
        </div>
        <div class="service text-center">
          <a href="javascript:void(0);"><img src="images/paperwaste.jpeg" alt="Image" class="img-fluid"></a>
          <div class="px-md-3">
            <h3><a href="javascript:void(0);">Eco-Friendly</a></h3>
            <p>The old manual system at Kenanga relied on paper forms. Parline Track replaces all paper-based processes, supporting UNIMAS's green campus commitment and reducing unnecessary waste.</p>
          </div>
        </div>
        <div class="service text-center">
          <a href="javascript:void(0);"><img src="images/package.jpeg" alt="Image" class="img-fluid"></a>
          <div class="px-md-3">
            <h3><a href="javascript:void(0);">Package Delivery</a></h3>
            <p>Staff at the Kenanga Parcel Hub register each parcel upon arrival and update its status in real time, so students are informed the moment their package is ready for collection.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</div><!-- /.site-wrap -->

<!-- ABOUT SECTION -->
<div class="site-section" id="about-section" style="padding:60px 0;background:#f8f8f8;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <div data-aos="fade-up">
          <?php
          $query = mysqli_query($con, "SELECT * FROM tblpage WHERE PageType='aboutus'");
          while ($row = mysqli_fetch_array($query)) { ?>
          <h2 style="color:#C8A951;font-weight:700;text-transform:uppercase;margin-bottom:16px;">
            <?php echo $row['PageTitle']; ?>
          </h2>
          <p style="color:#555;font-size:15px;max-width:600px;margin:0 auto 24px;">
            <?php echo $row['PageDescription']; ?>
          </p>
          <?php } ?>
          <img src="images/cargo_delivery_big.jpg" alt="Kenanga Parcel Hub"
            style="width:320px;height:220px;object-fit:cover;border-radius:12px;
            box-shadow:0 8px 24px rgba(0,0,0,0.12);margin-top:8px;">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CONTACT SECTION -->
<div class="site-section bg-light" id="contact-section">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center mb-5">
        <div class="block-heading-1">
          <span>Get In Touch</span>
          <h2>Contact Us</h2>
        </div>
      </div>
    </div>
    <div class="row">

      <!-- LEFT: Enquiry Form -->
      <div class="col-lg-6 mb-4">
        <div class="bg-white p-4 h-100" style="border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.07);">
          <h4 class="mb-4" style="color:#0A3D3D;">Send Us a Message</h4>
          <form action="" method="post">
            <div class="form-group row">
              <div class="col-md-6 mb-3">
                <label>Full Name <span style="color:red;">*</span></label>
                <input type="text" class="form-control" name="name" required placeholder="Enter Your Name"
                  oninvalid="this.setCustomValidity('Please fill in your full name')"
                  oninput="this.setCustomValidity('')">
              </div>
              <div class="col-md-6 mb-3">
                <label>Mobile Number <span style="color:red;">*</span></label>
                <input type="text" class="form-control" placeholder="e.g. 0123456789" name="phone"
                  required maxlength="15" pattern="[0-9]+"
                  oninvalid="this.setCustomValidity('Numbers only')"
                  oninput="this.setCustomValidity('')">
              </div>
            </div>
            <div class="form-group mb-3">
              <label>Email Address <span style="color:red;">*</span></label>
              <input type="email" class="form-control" placeholder="e.g. name@example.com" name="email" required
                oninvalid="this.setCustomValidity('Please enter a valid email')"
                oninput="this.setCustomValidity('')">
            </div>
            <div class="form-group mb-3">
              <label>Message <span style="color:red;">*</span></label>
              <textarea name="message" required class="form-control" placeholder="Write your message."
                rows="5"
                oninvalid="this.setCustomValidity('Please write your message')"
                oninput="this.setCustomValidity('')"></textarea>
            </div>
            <input type="submit" name="submit"
              class="btn btn-block btn-primary text-white py-2"
              value="Send Message">
          </form>
        </div>
      </div>

      <!-- RIGHT: Contact Info + Map -->
      <div class="col-lg-6 mb-4">
        <div class="bg-white p-4 h-100" style="border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.07);">

          <!-- Contact Info -->
          <h4 class="mb-3" style="color:#0A3D3D;">Contact Info</h4>
          <?php
          $query = mysqli_query($con, "SELECT * FROM tblpage WHERE PageType='contactus'");
          while ($row = mysqli_fetch_array($query)) { ?>
          <p class="mb-1"><strong>Address:</strong><br>
            <span style="color:#555;"><?php echo $row['PageDescription']; ?></span></p>
          <p class="mb-1 mt-2"><strong>Phone:</strong>
            <span style="color:#555;"> <?php echo htmlentities($row['MobileNumber']); ?></span></p>
          <p class="mb-1"><strong>Email:</strong>
            <span style="color:#555;"> <?php echo htmlentities($row['Email']); ?></span></p>
          <?php } ?>
          <p class="mb-2"><strong>Operating Hours:</strong></p>
          <div style="font-size:13px;color:#555;line-height:2;">
            <div><b>Mon – Thu:</b> &nbsp;8:00 AM – 12:00 PM &nbsp;|&nbsp; Break 12:00 – 2:00 PM &nbsp;|&nbsp; 2:00 PM – 5:00 PM</div>
            <div><b>Friday:</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;8:00 AM – 11:30 AM &nbsp;|&nbsp; Break 11:30 AM – 2:15 PM &nbsp;|&nbsp; 2:15 PM – 5:00 PM</div>
            <div><b>Sat – Sun:</b> &nbsp;<span style="color:#B71C1C;font-weight:bold;">Closed</span></div>
          </div>

          <hr style="border-color:#eee;">

          <!-- Map -->
          <p class="mb-2"><strong>Location</strong></p>
          <div style="border-radius:8px;overflow:hidden;border:2px solid #C8A951;">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.8!2d110.4553!3d1.4684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba7e9f8b7b0b7%3A0x1c7e2c5b3c1b4b5a!2sKolej%20Kenanga%20UNIMAS!5e0!3m2!1sen!2smy!4v1680000000000!5m2!1sen!2smy"
              width="100%" height="180" style="border:0;display:block;"
              allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
          <a href="https://maps.app.goo.gl/Rp7MvCdVPNjQ5Ngt6" target="_blank"
            class="btn btn-sm btn-outline-primary mt-2 d-block text-center">
            Open in Google Maps
          </a>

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
<script>
document.addEventListener('DOMContentLoaded', function () {
  const background = document.getElementById('parcelBackground');
  for (let i = 0; i < 10; i++) {
    const shape = document.createElement('div');
    shape.classList.add('parcel-shape');
    const size = Math.random() * 60 + 30;
    shape.style.width = size + 'px';
    shape.style.height = size + 'px';
    shape.style.left = (Math.random() * 100) + '%';
    shape.style.animationDuration = (Math.random() * 10 + 10) + 's';
    shape.style.animationDelay = (Math.random() * 0.5) + 's';
    background.appendChild(shape);
  }
});
</script>
</body>
</html>