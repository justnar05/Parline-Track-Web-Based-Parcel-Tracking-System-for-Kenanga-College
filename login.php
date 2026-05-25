<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['login'])) {
    $emailOrUsername = $_POST['emailOrUsername'];
    $password        = $_POST['password'];

    // Detect staff (has @) vs admin (no @)
    if (strpos($emailOrUsername, '@') !== false) {
        // ── STAFF LOGIN ── uses prepared statement, password stored as md5
        $hashed = md5($password);
        $query  = mysqli_prepare($con, "SELECT ID, status FROM tblstaff WHERE StaffEmail=? AND StaffPassword=?");
        mysqli_stmt_bind_param($query, "ss", $emailOrUsername, $hashed);
        mysqli_stmt_execute($query);
        mysqli_stmt_store_result($query);
        mysqli_stmt_bind_result($query, $ID, $status);
        if (mysqli_stmt_fetch($query)) {
            if ($status == '1') {
                $_SESSION['cmssid'] = $ID;
                header('location: staff/dashboard.php');
                exit();
            } else {
                $msg = "Your account is inactive. Please contact the administrator.";
            }
        } else {
            $msg = "Invalid email or password.";
        }
        mysqli_stmt_close($query);
    } else {
        // ── ADMIN LOGIN ── uses md5 password
        $hashed = md5($password);
        $query  = mysqli_query($con, "SELECT ID FROM tbladmin WHERE UserName='$emailOrUsername' AND Password='$hashed'");
        $ret    = mysqli_fetch_array($query);
        if ($ret) {
            $_SESSION['cmsaid'] = $ret['ID'];
            header('location: admin/dashboard.php');
            exit();
        } else {
            $msg = "Invalid Details.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Login</title>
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
                    <img src="logincss/assets/images/users/kenanga_logo.png"
                         alt="Kenanga College" style="width:70px;height:70px;border-radius:50%;
                         object-fit:cover;border:3px solid #C8A951;display:block;margin:0 auto 8px;">
                    <div><span style="font-size:15px;font-weight:bold;">Parline Track</span><br>
                    <span style="font-size:11px;color:#888;">Kenanga College, UNIMAS</span></div>
                </a>
            </div>
            <div class="m-t-10 p-20">
                <div class="row">
                    <div class="col-12 text-center">
                        <h6 class="text-muted text-uppercase m-b-0 m-t-0">Sign In</h6>
                        <p class="text-muted" style="font-size:12px;margin-top:5px;">
                            Staff: use your <strong>email</strong> &nbsp;|&nbsp; Admin: use your <strong>username</strong>
                        </p>
                    </div>
                </div>
                <p style="font-size:16px;color:red;" align="center"><?php if (!empty($msg)) echo $msg; ?></p>
                <form class="m-t-20" action="" method="post" name="login">
                    <div class="form-group row">
                        <div class="col-12">
                            <input class="form-control" type="text" required name="emailOrUsername"
                                placeholder="Email (staff) or Username (admin)">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <input class="form-control" type="password" name="password" required placeholder="Password">
                        </div>
                    </div>
                    <div class="form-group text-center row m-t-10">
                        <div class="col-12">
                            <button class="btn btn-success btn-block waves-effect waves-light"
                                type="submit" name="login">Login</button>
                        </div>
                    </div>
                    <div class="form-group row m-t-30 mb-0">
                        <div class="col-12">
                            <a href="forgot-password.php" class="text-muted">
                                <i class="fa fa-lock m-r-5"></i> Forgot your password?
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="m-t-20">
        <div class="text-center">
            <p class="text-white">
                <strong>Go Back :</strong>
                <a href="index.php" class="btn btn-primary btn-sm m-l-5"><b>Home Page</b></a>
            </p>
        </div>
    </div>
</div>
<script src="logincss/assets/js/jquery.min.js"></script>
<script src="logincss/assets/js/bootstrap.bundle.min.js"></script>
<script src="logincss/assets/js/jquery.core.js"></script>
<script src="logincss/assets/js/jquery.app.js"></script>
</body>
</html>
