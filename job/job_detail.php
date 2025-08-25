<?php
include '../db.php';
include '../header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Invalid job ID</p>";
    include '../footer.php';
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT jobs.*, companies.company_name, companies.logo, companies.email 
          FROM jobs 
          JOIN companies ON jobs.company_id = companies.id 
          WHERE jobs.id = $id";

$result = mysqli_query($conn, $query);

// 🛠 Check for query errors before using $result
if (!$result) {
    echo "<p>Query failed: " . mysqli_error($conn) . "</p>";
    include '../footer.php';
    exit;
}

if (mysqli_num_rows($result) == 1) {
    $job = mysqli_fetch_assoc($result);
} else {
    echo "<p>Job not found.</p>";
    include '../footer.php';
    exit;
}
?>

<link rel="stylesheet" href="style2.css">

<div class="job-detail-container">
    <div class="company-info">
        <?php if (!empty($job['logo'])): ?>
            <img src="../uploads/<?= htmlspecialchars($job['logo']) ?>" alt="Company Logo" class="company-logo">
        <?php endif; ?>
        <h3 class="company-name"><?= htmlspecialchars($job['company_name']) ?></h3>
        <p class="company-address"><strong> <?= htmlspecialchars($job['email']) ?></strong></p>
    </div>

    <h2><?= htmlspecialchars($job['job_title']) ?></h2>
    <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
    <p><strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
    <p><strong>Qualification:</strong> <?= htmlspecialchars($job['qualification']) ?></p>
    <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
    <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($job['description'])) ?></p>

    <div class="job-detail-actions">
        <a href="view_job.php" class="back-link">← Back to Jobs</a>
        <a href="apply_job.php?id=<?= $job['id'] ?>" class="apply-btn">Apply Now</a>
    </div>
</div>

<?php include '../footer.php'; ?>
