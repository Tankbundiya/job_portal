<?php
include '../session_check.php';
if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}
include '../db.php';
include '../header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Invalid job ID</p>";
    include '../footer.php';
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM jobs WHERE id = $id");

if (mysqli_num_rows($result) == 1) {
    $job = mysqli_fetch_assoc($result);
} else {
    echo "<p>Job not found.</p>";
    include '../footer.php';
    exit;
}
?>

<link rel="stylesheet" href="job.css">

<div class="job-detail-container">
    <h2>Apply for: <?= htmlspecialchars($job['job_title']) ?></h2>
    
    <form method="post" action="submit_application.php" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">

        <label>Your Full Name</label>
        <input type="text" name="name" required>

        <label>Your Email</label>
        <input type="email" name="email" required>

        <label>Your Resume (PDF/DOC)</label>
        <input type="file" name="resume_file" accept=".pdf,.doc,.docx" required>

        <div class="btn-group">
            <a href="view_job.php" class="cancel-btn">Cancel</a>
            <button type="submit" class="submit-btn">Submit Application</button>
            
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>
