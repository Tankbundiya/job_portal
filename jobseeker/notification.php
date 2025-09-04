<?php
include '../db.php';
include '../session_check.php';
include '../header.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

$query = "SELECT * FROM job_seekers_notifications ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("❌ Query Failed: " . mysqli_error($conn));
}
?>

<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container"> 
    <?php include 'sidebar.php'; ?> 
    <div class="notification-content">
        <h2>📢 Job Notifications</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="notification-card">
                    <div class="note message">
                        <?= htmlspecialchars($row['message']) ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No notifications yet.</p>
        <?php endif; ?>
    </div>

</div>

<?php include '../footer.php'; ?>
