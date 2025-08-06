<?php
include 'db.php';
include 'header.php';

$result = mysqli_query($conn, "SELECT * FROM jobs ORDER BY id DESC");
?>

<link rel="stylesheet" href="view_job.css">

<div class="view-job-container">
    <h2 class="view-job-heading">Find Your Dream Job....</h2>

    <div class="search-box">
        <input type="text" placeholder="Search for jobs...">
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($job = mysqli_fetch_assoc($result)): ?>
            <div class="job-box">
                <h3><?= htmlspecialchars($job['job_title']) ?></h3>
                <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                <p><strong>Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
                <p><strong>Qualification:</strong> <?= htmlspecialchars($job['qualification']) ?></p>
                <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
                <p><strong>Description:</strong> <?= htmlspecialchars($job['description']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-jobs">No job posts found.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
