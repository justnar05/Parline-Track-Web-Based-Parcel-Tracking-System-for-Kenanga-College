<?php
$con = mysqli_connect("localhost", "root", "", "parlinetrack");
if (mysqli_connect_errno()) {
    echo "Connection Failed: " . mysqli_connect_error();
    exit();
}
?>
