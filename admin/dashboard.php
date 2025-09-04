<?php
include '../db.php';
include '../session_check.php';
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();  
}

$jobseekers = $employers = $jobs = 0;

$result1 = mysqli_query($conn, "SELECT * FROM job_seekers"); 
if ($result1) {
    $jobseekers = mysqli_num_rows($result1);
} else {
    echo "❌ Error fetching job seekers: " . mysqli_error($conn);
}

$result2 = mysqli_query($conn, "SELECT * FROM companies");
if ($result2) {
    $employers = mysqli_num_rows($result2);
} else {
    echo "❌ Error fetching employers: " . mysqli_error($conn);
}

$result3 = mysqli_query($conn, "SELECT * FROM jobs");
if ($result3) {
    $jobs = mysqli_num_rows($result3);
} else {
    echo "❌ Error fetching jobs: " . mysqli_error($conn);
}
?>

<?php include '../header.php'; ?>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="admin-container">
<?php include 'sidebar.php' ?>

    <main class="main-content">
        <h2>Admin Dashboard</h2>
        <div class="cards">
            <div class="card">
                <h3>Total Job Seekers</h3>
                <p><?= $jobseekers ?></p>
            </div>
            <div class="card">
                <h3>Total Employers</h3>
                <p><?= $employers ?></p>
            </div>
            <div class="card">
                <h3>Total Jobs</h3>
                <p><?= $jobs ?></p>
            </div>
        </div>
    </main>
</div>
<?php include '../footer.php'; ?>
