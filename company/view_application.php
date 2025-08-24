<?php
include '../db.php';
include '../header.php';
session_start();

// 🔐 Check company login
if (!isset($_SESSION['company_id'])) {
    echo "<script>alert('Please login first'); window.location.href='../login.php';</script>";
    exit();
}

$company_id = $_SESSION['company_id'];

// Fetch applications for this company
$query = mysqli_query($conn, "SELECT a.*, j.job_title 
                              FROM applications a 
                              JOIN jobs j ON a.job_id = j.id 
                              WHERE a.company_id='$company_id'
                              ORDER BY a.applied_at DESC");
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">

<div class="main-container">
    <?php include 'sidebar.php'; ?>
    <div class="content">
        <h2>Job Applications</h2>
        <table class="app-table">
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Applicant Name</th>
                <th>Email</th>
                <th>Resume</th>
                <th>Applied At</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td data-label="Job Title"><?php echo $row['job_title']; ?></td>
                <td data-label="Applicant Name"><?php echo $row['full_name']; ?></td>
                <td data-label="Email"><?php echo $row['email']; ?></td>
                <td data-label="Resume"><a href="../uploads/<?php echo $row['resume']; ?>" target="_blank">View Resume</a></td>
                <td data-label="Applied At"><?php echo $row['applied_at']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../footer.php'; ?>
