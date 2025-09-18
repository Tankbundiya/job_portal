<?php
session_start();
include '../session_check.php';
include '../db.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href='../login.php';</script>";
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

// ================= UPDATE & UPLOAD =================
if (isset($_POST['update']) || isset($_POST['upload'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $projects = mysqli_real_escape_string($conn, $_POST['projects']);

    $resume_file = "";
    $file_uploaded = false;

    // File upload only if file selected
    if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] == 0) {
        $target_dir = "../uploads/resumes/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $resume_file = time() . "_" . basename($_FILES["resume_file"]["name"]);
        $target_file = $target_dir . $resume_file;

        if (move_uploaded_file($_FILES["resume_file"]["tmp_name"], $target_file)) {
            $file_uploaded = true;
        }
    }

    $sql = "INSERT INTO resumes (jobseeker_id, name, email, education, experience, skills, projects, resume_file, created_at, updated_at)
        VALUES ('$jobseeker_id', '$name', '$email', '$education', '$experience', '$skills', '$projects', " . 
        ($file_uploaded ? "'$resume_file'" : "resume_file") . ", NOW(), NOW())
        ON DUPLICATE KEY UPDATE 
            education='$education',
            experience='$experience',
            skills='$skills',
            projects='$projects'," .
            ($file_uploaded ? "resume_file='$resume_file'," : "") . "
            updated_at=NOW()";

    if (mysqli_query($conn, $sql)) {
        if (isset($_POST['update'])) {
            // ✅ Update mate session message
            $_SESSION['success'] = "✅ Resume updated successfully!";
            header("Location: resume.php");
            exit();
        } elseif (isset($_POST['upload'])) {
            // ✅ Upload mate confirm box (OK/Cancel)
            if ($file_uploaded) {
                echo "<script>
                        if(confirm('📂 Resume file uploaded successfully! Do you want to continue?')){
                            window.location.href='resume.php';
                        } else {
                            window.location.href='../dashboard.php';
                        }
                      </script>";
            } else {
                echo "<script>
                        if(confirm('ℹ️ Details updated successfully! (No new file uploaded). Continue?')){
                            window.location.href='resume.php';
                        } else {
                            window.location.href='../dashboard.php';
                        }
                      </script>";
            }
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// ================= DELETE =================
if (isset($_POST['delete'])) {
    $result = mysqli_query($conn, "SELECT resume_file FROM resumes WHERE jobseeker_id='$jobseeker_id'");
    $row = mysqli_fetch_assoc($result);

    if ($row && !empty($row['resume_file'])) {
        $file_path = "../uploads/resumes/" . $row['resume_file'];
        if (file_exists($file_path)) {
            unlink($file_path); // delete actual file
        }
    }

    mysqli_query($conn, "DELETE FROM resumes WHERE jobseeker_id='$jobseeker_id'");

    // ✅ Delete mate confirm popup
    echo "<script>
            if(confirm('🗑️ Resume deleted successfully! Do you want to go back to Resume page?')){
                window.location.href='resume.php';
            } else {
                window.location.href='../dashboard.php';
            }
          </script>";
    exit();
}
?>
