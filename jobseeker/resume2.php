<?php
include '../session_check.php';
include '../db.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href='../login.php';</script>";
    exit();
}

if (isset($_POST['save'])) {
    $jobseeker_id = $_SESSION['jobseeker_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $projects = mysqli_real_escape_string($conn, $_POST['projects']);

    $resume_file = "";
    $upload_message = ""; 

    if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] == 0) {
        $target_dir = "../uploads/resumes/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $resume_file = time() . "_" . basename($_FILES["resume_file"]["name"]);
        $target_file = $target_dir . $resume_file;

        if (move_uploaded_file($_FILES["resume_file"]["tmp_name"], $target_file)) {
            $upload_message = "Resume uploaded successfully!"; 
        } else {
            echo "<script>alert('File upload failed!');</script>";
            $resume_file = "";
        }
    }

    $check = mysqli_query($conn, "SELECT id FROM resumes WHERE jobseeker_id='$jobseeker_id'");
    if (mysqli_num_rows($check) > 0) {
        $sql = "UPDATE resumes SET 
                    name='$name', 
                    email='$email', 
                    education='$education', 
                    experience='$experience', 
                    skills='$skills', 
                    projects='$projects'";

        if ($resume_file != "") {
            $sql .= ", resume_file='$resume_file'";
        }

        $sql .= " WHERE jobseeker_id='$jobseeker_id'";
    } else {
        $sql = "INSERT INTO resumes 
                    (jobseeker_id, name, email, education, experience, skills, projects, resume_file) 
                VALUES 
                    ('$jobseeker_id', '$name', '$email', '$education', '$experience', '$skills', '$projects', '$resume_file')";
    }

    if (mysqli_query($conn, $sql)) {
        if ($upload_message != "") {
            echo "<script>alert('$upload_message'); window.location.href='resume.php';</script>";
        } else {
            echo "<script>alert('Resume details saved successfully!'); window.location.href='resume.php';</script>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
