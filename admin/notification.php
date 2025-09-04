<?php
include '../header.php';
include '../db.php';
include '../session_check.php';
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();  
}
?>

<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">
 
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h2>Notifications</h2>

        <div class="notification-card">
            <h3>Company Verifications</h3>
            <?php
            $company_query = mysqli_query($conn, "SELECT company_name FROM companies WHERE verified = 1 ORDER BY id DESC LIMIT 5");
            while ($row = mysqli_fetch_assoc($company_query)) {
                echo "<div class='note success'>✔️ {$row['company_name']} has been verified and can post jobs.</div>";
            }
            ?>
        </div>

        <div class="notification-card">
            <h3>Contact Messages</h3>
            <?php
            $msg_query = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
            while ($msg = mysqli_fetch_assoc($msg_query)) {
                echo "<div class='note message'>";
                echo "<strong>{$msg['name']} ({$msg['email']})</strong><br>";
                echo nl2br(htmlspecialchars($msg['message']));
                echo "<br><small>Sent on: {$msg['created_at']}</small>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
