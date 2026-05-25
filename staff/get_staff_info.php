<?php
include('includes/dbconnection.php');

if (isset($_POST['staffID'])) {
    $staffID = mysqli_real_escape_string($con, $_POST['staffID']);
    $query   = "SELECT StaffName, StaffMobilenumber, StaffPosition FROM tblstaff WHERE StaffID='$staffID'";
    $result  = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'success'           => true,
            'StaffName'         => $row['StaffName'],
            'StaffMobilenumber' => $row['StaffMobilenumber'],
            'StaffPosition'     => $row['StaffPosition']
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>
