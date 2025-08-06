<?php
include '../db.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $status = ($status == '1') ? 1 : 0;
    $notification = ($status == 1) ? 'You are now verified and can post jobs.' : '';

    $sql = "UPDATE companies SET verified = '$status', notification = '$notification' WHERE id = '$id'";
    mysqli_query($conn, $sql);
}

header("Location: company.php");
exit();
?>
