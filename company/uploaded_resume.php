<?php
include '../session_check.php';
include '../db.php';
include '../header.php';

    if (!isset($_SESSION['company_id'])) {
        echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
        exit();
    }
$sql = "SELECT r.* FROM resumes r ORDER BY r.updated_at DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="main-container">
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h2>All Uploaded Resumes</h2>

        <div class="resume-cards">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="resume-card">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                        <p><strong>Education:</strong> <?php echo nl2br(htmlspecialchars($row['education'])); ?></p>
                        <p><strong>Experience:</strong> <?php echo nl2br(htmlspecialchars($row['experience'])); ?></p>
                        <p><strong>Skills:</strong> <?php echo htmlspecialchars($row['skills']); ?></p>
                        <p><strong>Projects:</strong><br><?php echo nl2br(htmlspecialchars($row['projects'])); ?></p>

                        <?php if (!empty($row['resume_file'])): ?>
                            <a href="../uploads/resumes/<?php echo htmlspecialchars($row['resume_file']); ?>" target="_blank">📄 View
                                Resume</a>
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

<?php include '../footer.php'; ?>