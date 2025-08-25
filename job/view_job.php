<?php
include '../db.php';
include '../header.php';

$result = mysqli_query($conn, "SELECT * FROM jobs ORDER BY id DESC");
?>

<link rel="stylesheet" href="style2.css">

<div class="view-job-container">
    <h2 class="view-job-heading">Find Your Dream Job....</h2>

    <div class="search-box">
        <input type="search" placeholder="Search for jobs..." id="jobSearchInput">
        <i class="fa fa-search"></i>
    </div>

    <div class="job-list" id="jobList">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($job = mysqli_fetch_assoc($result)): ?>
                <a href="job_detail.php?id=<?= $job['id'] ?>" class="job-box">
                    <h3><?= htmlspecialchars($job['job_title']) ?></h3>
                    <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
                    <p><strong>Type:</strong> <?= htmlspecialchars($job['job_type']) ?></p>
                    <p><strong>Qualification:</strong> <?= htmlspecialchars($job['qualification']) ?></p>
                    <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience']) ?></p>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-jobs">No job posts found.</p>
        <?php endif; ?>
    </div>
</div>
<script>
document.getElementById('jobSearchInput').addEventListener('keyup', function () {
    let input = this.value.toLowerCase();
    let jobBoxes = document.querySelectorAll('.job-box');

    
    jobBoxes.forEach(function (box) {
        let text = box.textContent.toLowerCase();
        box.style.display = text.includes(input) ? '' : 'none';
    });
});
</script>


<?php include '../footer.php'; ?>
