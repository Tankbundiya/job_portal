<?php
include '../session_check.php';
include '../header.php';
include '../db.php';
    if (!isset($_SESSION['company_id'])) {
        echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
        exit();
    }
    $company_id = $_SESSION['company_id'];

// Fetch company info
$company_result = mysqli_query($conn, "SELECT verified, company_name, notification FROM companies WHERE id = $company_id");
$company = mysqli_fetch_assoc($company_result);

// Fetch job applications for this company's jobs
$applications_result = mysqli_query($conn, "
    SELECT a.id AS application_id, a.applied_at, j.job_title, js.full_name AS seeker_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN job_seekers js ON a.jobseeker_id = js.id
    WHERE j.company_id = $company_id
    ORDER BY a.applied_at DESC
");
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <?php
        $company_id = $_SESSION['company_id'];
        $result = mysqli_query($conn, "SELECT verified, company_name FROM companies WHERE id = $company_id");
        $company = mysqli_fetch_assoc($result);
        ?>

        <div class="notification-section">
            <h2>📢 Notifications</h2>

            <?php if ($company['verified']): ?>
                <div class="notification-card success-card">
                    <p>✅ Welcome <strong><?= $company['company_name'] ?></strong>!</p>
                    <p>Your company is <strong>verified</strong>. You can now post jobs.</p>
                    <?php if (!empty($company['notification'])): ?>
                        <p style="color: green;"><?= $company['notification'] ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="notification-card warning-card">
                    <p>⚠️ Hello <strong><?= $company['company_name'] ?></strong>, your company is <strong>not verified</strong>.</p>
                    <p>You cannot post jobs until verified by admin.</p>
                </div>
            <?php endif; ?>

            <!-- Job Applications -->
            <?php if (mysqli_num_rows($applications_result) > 0): ?>
                <?php while ($application = mysqli_fetch_assoc($applications_result)): ?>
                    <div class="notification-card info-card">
                        <p>📄 <strong><?= htmlspecialchars($application['seeker_name']) ?></strong> applied for 
                        <strong><?= htmlspecialchars($application['job_title']) ?></strong> on 
                        <?= date('d M Y H:i', strtotime($application['applied_at'])) ?>.</p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="notification-card info-card">
                    <p>No new applications yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
