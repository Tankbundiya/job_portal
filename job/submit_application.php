<?php
include '../session_check.php';
include '../db.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_id = intval($_POST['job_id']);
    $jobseeker_id = $_SESSION['jobseeker_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Get company_id from jobs table
    $jobQuery = mysqli_query($conn, "SELECT company_id FROM jobs WHERE id = $job_id");
    $jobRow = mysqli_fetch_assoc($jobQuery);
    $company_id = $jobRow['company_id'];

    // Resume upload handling
    $resume_file = "";
    if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] == 0) {
        $target_dir = "../uploads/resumes/";   // 🔹 parent uploads/resumes folder

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $resume_file = time() . "_" . basename($_FILES["resume_file"]["name"]);
        move_uploaded_file($_FILES["resume_file"]["tmp_name"], $target_dir . $resume_file);
    }

    // Save only relative path in DB
    $resume_db_path = "resumes/" . $resume_file;

    $sql = "INSERT INTO applications (job_id, company_id, jobseeker_id, full_name, email, resume) 
            VALUES ('$job_id', '$company_id', '$jobseeker_id', '$name', '$email', '$resume_db_path')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Application submitted successfully!'); window.location.href='view_job.php';</script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
