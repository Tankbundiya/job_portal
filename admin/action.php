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
        $sql = "DELETE FROM companies WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: company.php");
            exit();
        }
    } 
    
    elseif ($action == "block") {
        $sql = "UPDATE companies SET status = 'blocked' WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: company.php");
            exit();
        }
    } 

    elseif ($action == "unblock") {
        $sql = "UPDATE companies SET status = 'active' WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: company.php");
            exit();
        }
    } 

    else {
        header("Location: company.php?msg=invalid_action");
        exit();
    }
} else {
    header("Location: company.php?msg=invalid_request");
    exit();
}
?>
