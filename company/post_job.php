<?php
include '../session_check.php';
if (!isset($_SESSION['company_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

include 'verify.php';
include '../header.php'; 
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="container">
    <?php include 'sidebar.php'; ?>

    <div class="post-job-form">
        <h2>Post a Job</h2>
        <form action="post_job_submit.php" method="POST">
            <label>Job Title</label>
            <input type="text" name="job_title" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Job Type</label>
            <input type="text" name="job_type" required>

            <label>Qualification</label>
            <input type="text" name="qualification" required>

            <label>Requirement</label>
            <input type="text" name="requirement" required>

            <label>Experience</label>
            <input type="text" name="experience" required>

            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>

            <button type="submit">post Job</button>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>
