<?php
include 'session_check.php';
include 'db.php';
include 'header.php';

$sql = "SELECT r.*, j.full_name AS jobseeker_name, j.email AS jobseeker_email
        FROM resumes r
        JOIN job_seekers j ON r.jobseeker_id = j.id
        ORDER BY r.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<link rel="stylesheet" href="style.css">

<div class="main-container">
    <div class="content">
        <h2>All Uploaded Resumes</h2>

        <div class="resume-list">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="resume-table" border="1" cellpadding="8" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Jobseeker</th>
                            <th>Email</th>
                            <th>Education</th>
                            <th>Experience</th>
                            <th>Skills</th>
                            <th>Projects</th>
                            <th>Resume File</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['jobseeker_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['jobseeker_email']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['education'])); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['experience'])); ?></td>
                                <td><?php echo htmlspecialchars($row['skills']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['projects'])); ?></td>
                                <td>
                                    <?php if (!empty($row['resume_file'])): ?>
                                        <a href="uploads/resumes/<?php echo $row['resume_file']; ?>" target="_blank">📄 View Resume</a>
                                    <?php else: ?>
                                        No file
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No resumes uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
