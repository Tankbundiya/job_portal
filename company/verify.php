<link rel="stylesheet" href="../css/sidebar.css">
<?php
include '../db.php';
$company_id = $_SESSION['company_id'];

$check = mysqli_query($conn, "SELECT verified FROM companies WHERE id = $company_id");
$row = mysqli_fetch_assoc($check);

if (!$row['verified']) {
    include '../header.php';
    echo "<link rel='stylesheet' href='company.css'>";
    echo "<div class='container'>";
    include 'sidebar.php';
    echo "<div class='post-job-form'>";
    echo "<h2>Post a Job</h2>";
    echo "<p style='color:red;'>⚠️ Your company is not verified yet. You cannot post jobs.</p>";
    echo "</div></div>";
    include '../footer.php';
    exit();
}
?>
