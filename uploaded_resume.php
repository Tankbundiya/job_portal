<?php
include 'session_check.php';
include 'db.php';
include 'header.php';

$sql = "SELECT r.*, j.full_name AS jobseeker_name, j.email AS jobseeker_email
        FROM resumes r
        JOIN job_seekers j ON r.jobseeker_id = j.id
        ORDER BY r.updated_at DESC";


$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<link rel="stylesheet" href="style.css">

<div class="main-container">
    <div class="content">
        <h2>All Uploaded Resumes</h2>

        <div class="resume-cards">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="resume-card">
                        <h3><?php echo htmlspecialchars($row['jobseeker_name']); ?></h3>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($row['jobseeker_email']); ?></p>
                        <p><strong>Education:</strong><?php echo nl2br(htmlspecialchars($row['education'])); ?></p>
                        <p><strong>Experience:</strong><?php echo nl2br(htmlspecialchars($row['experience'])); ?></p>
                        <p><strong>Skills:</strong> <?php echo htmlspecialchars($row['skills']); ?></p>
                        <p><strong>Projects:</strong><br><?php echo nl2br(htmlspecialchars($row['projects'])); ?></p>
                        <?php if (!empty($row['resume_file'])): ?>
                            <a href="uploads/resumes/<?php echo $row['resume_file']; ?>" target="_blank">📄 View Resume</a>
                        <?php else: ?>
                            <p><em>No file uploaded</em></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No resumes uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
