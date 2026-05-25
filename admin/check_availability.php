<?php
require_once("includes/dbconnection.php");
if (!empty($_POST["emailid"])) {
    $email = $_POST["emailid"];
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        echo '<div class="alert alert-danger"><strong>Invalid Email!</strong></div>';
    } else {
        $sql = mysqli_query($con,"SELECT StaffEmail FROM tblstaff WHERE StaffEmail='$email'");
        if (mysqli_num_rows($sql) > 0) {
            echo "<span style='color:red'>Email already associated with another account.</span>";
            echo "<script>\$('#submit').prop('disabled',true);</script>";
        } else {
            echo '<div class="alert alert-success"><strong>Great!</strong> This email is available.</div>';
            echo "<script>\$('#submit').prop('disabled',false);</script>";
        }
    }
}
?>
