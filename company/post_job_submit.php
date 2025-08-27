<?php
include '../session_check.php';
include '../db.php';
session_start();
if (!isset($_SESSION['company_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = $_SESSION['company_id'];
    $job_title = $_POST['job_title'] ?? '';
    $location = $_POST['location'] ?? '';
    $job_type = $_POST['job_type'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $requirement = $_POST['requirement'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!$conn) {
        die("❌ DB Connection failed: " . mysqli_connect_error());
    }

    $query = "INSERT INTO jobs (company_id, job_title, location, job_type, qualification, requirement, experience, description) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        die("❌ SQL Prepare Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, 'isssssss', $company_id, $job_title, $location, $job_type, $qualification, $requirement, $experience, $description);

    if (mysqli_stmt_execute($stmt)) {
        // ✅ Get the inserted job ID
        $job_id = mysqli_insert_id($conn);

        // ✅ Insert into job_seekers_notifications table
        $message = "📢 New job posted: $job_title in $location";
        $noti_sql = "INSERT INTO job_seekers_notifications (job_id, message) VALUES (?, ?)";
        $noti_stmt = mysqli_prepare($conn, $noti_sql);
        if ($noti_stmt) {
            mysqli_stmt_bind_param($noti_stmt, 'is', $job_id, $message);
            mysqli_stmt_execute($noti_stmt);
            mysqli_stmt_close($noti_stmt);
        }

        echo "<script>
            alert('✅ Job posted successfully!');
            window.location.href = '../view_job.php';
        </script>";
    } else {
        die("❌ Execute failed: " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    echo "❌ Invalid request method.";
}
?>
