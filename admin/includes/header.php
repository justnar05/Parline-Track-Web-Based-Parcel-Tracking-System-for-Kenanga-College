<div class="topbar">
    <div class="topbar-left">
        <a href="dashboard.php" class="logo">
            <i class="zmdi zmdi-accounts-list-alt"></i>
            <span style="font-size:13px;letter-spacing:0;">Parline Track</span>
        </a>
    </div>
    <nav class="navbar-custom">
        <ul class="list-inline float-right mb-0">
            <li class="list-inline-item dropdown notification-list">
                <a class="nav-link dropdown-toggle waves-effect waves-light nav-user"
                    data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="zmdi zmdi-account-circle" style="font-size:32px;color:#6c757d;vertical-align:middle;"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right profile-dropdown" aria-labelledby="Preview">
                    <?php
                    $admid = $_SESSION['cmsaid'];
                    $ret   = mysqli_query($con, "SELECT AdminName FROM tbladmin WHERE ID='$admid'");
                    $row   = mysqli_fetch_array($ret);
                    $name  = $row['AdminName'];
                    ?>
                    <div class="dropdown-item noti-title">
                        <h5 class="text-overflow"><small>Welcome ! <?php echo $name; ?></small></h5>
                    </div>
                    <a href="adminprofile.php" class="dropdown-item notify-item"><i class="zmdi zmdi-account-circle"></i> <span>Profile</span></a>
                    <a href="changepassword.php" class="dropdown-item notify-item"><i class="zmdi zmdi-settings"></i> <span>Change Password</span></a>
                    <a href="logout.php" class="dropdown-item notify-item"><i class="zmdi zmdi-power"></i> <span>Logout</span></a>
                </div>
            </li>
        </ul>
        <ul class="list-inline menu-left mb-0">
            <li class="float-left">
                <button class="button-menu-mobile open-left waves-light waves-effect"><i class="zmdi zmdi-menu"></i></button>
            </li>
        </ul>
    </nav>
</div>
