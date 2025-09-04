<?php
include '../session_check.php';
include '../header.php';
include '../db.php';
    if (!isset($_SESSION['company_id'])) {
        echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
        exit();
    }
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
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
