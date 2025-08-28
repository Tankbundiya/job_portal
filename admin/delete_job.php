<?php
include '../db.php';
include '../session_check.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href='../login.php';</script>";
    exit();
}

if (isset($_GET['id'])) {
    $job_id = intval($_GET['id']); 

    $sql = "DELETE FROM jobs WHERE id = $job_id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Job deleted successfully'); window.location.href='job.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting job: " . mysqli_error($conn) . "'); window.location.href='job.php';</script>";
    }
} else {
    echo "<script>alert('❌ Invalid Job ID'); window.location.href='job.php';</script>";
}
?>
