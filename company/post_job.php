<?php
include '../session_check.php';
if (!isset($_SESSION['company_id'])) {
    header("Location: ../login.php");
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
        <form action="post_job_submit.php" method="POST" autocomplete="off">
            <label>Job Title</label>
            <input type="text" name="job_title" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Job Type</label>
            <select name="job_type" id="job_type" required>
                <option value="">-- Select Job Type --</option>
                <option value="Full-Time">Full-Time</option>
                <option value="Part-Time">Part-Time</option>
                <option value="Internship">Internship</option>
                <option value="Freelance">Freelance</option>
                <option value="Contract">Contract</option>
                <option value="Temporary">Temporary</option>
                <option value="Remote">Remote</option>
                <option value="Hybrid">Hybrid</option>
            </select>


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