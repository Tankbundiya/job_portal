<?php
include '../db.php';
include '../session_check.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "delete") {
        $sql = "DELETE FROM job_seekers WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: jobseeker.php");
        exit();
    } 
    elseif ($action == "block") {
        $sql = "UPDATE job_seekers SET status = 'blocked' WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: jobseeker.php");
        exit();
    } 
    elseif ($action == "unblock") {
        $sql = "UPDATE job_seekers SET status = 'active' WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: jobseeker.php");
        exit();
    } 
    else {
        header("Location: jobseeker.php");
        exit();
    }
} else {
    header("Location: jobseeker.php");
    exit();
}
?>
