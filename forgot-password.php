<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $contactno = mysqli_real_escape_string($con, $_POST['contactno']);
    $email     = mysqli_real_escape_string($con, $_POST['email']);

    $queryAdmin = mysqli_query($con, "SELECT ID FROM tbladmin WHERE Email='$email'");
    $adminResult = mysqli_fetch_array($queryAdmin);

    $queryStaff = mysqli_query($con, "SELECT ID FROM tblstaff WHERE StaffEmail='$email' AND StaffMobilenumber='$contactno'");
    $staffResult = mysqli_fetch_array($queryStaff);

    if ($adminResult || $staffResult) {
        $_SESSION['contactno'] = $contactno;
        $_SESSION['email']     = $email;
        $msg = "Account found. Please contact admin to reset your password.";
    } else {
        $msg = "Invalid Details. Please try again.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Forgot Password</title>
    <link rel="icon" href="logincss/assets/images/users/favicon.ico" type="image/x-icon">
    <link href="logincss/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="logincss/assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="logincss/assets/js/modernizr.min.js"></script>
</head>
<body>
<div class="account-pages"></div>
<div class="clearfix"></div>
<div class="wrapper-page">
    <div class="account-bg">
        <div class="card-box mb-0">
            <div class="text-center m-t-20">
                <a href="index.php" class="logo">
                    <i class="zmdi zmdi-lock-open"></i>
                    <div><span>Parline Track<br>Forgot Password</span></div>
                </a>
            </div>
            <div class="m-t-10 p-20">
                <p style="font-size:16px;color:red;" align="center"><?php if (!empty($msg)) echo $msg; ?></p>
                <form class="m-t-20" action="" method="post" name="submit">
                    <div class="form-group row">
                        <div class="col-12">
                            <input class="form-control" type="email" required name="email" placeholder="Email">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <input class="form-control" type="text" name="contactno" required placeholder="Mobile Number">
                        </div>
                    </div>
                    <div class="form-group text-center row m-t-10">
                        <div class="col-12">
                            <button class="btn btn-success btn-block waves-effect waves-light"
                                type="submit" name="submit">Reset</button>
                        </div>
                    </div>
                    <div class="form-group row m-t-30 mb-0">
                        <div class="col-12">
                            <a href="login.php" class="text-muted"><i class="zmdi zmdi-key m-r-5"></i> Back to Login</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<script src="logincss/assets/js/jquery.min.js"></script>
<script src="logincss/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
