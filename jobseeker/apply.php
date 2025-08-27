<?php
include '../session_check.php';
include '../db.php';
include '../header.php';
session_start();
if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

$sql = "SELECT a.id, j.job_title, j.location, c.company_name, a.applied_at
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN companies c ON j.company_id = c.id
        WHERE a.jobseeker_id = $jobseeker_id
        ORDER BY a.applied_at DESC";

$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="jobseeker.css">

<div class="dashboard-container">
     <?php include 'sidebar.php' ?> 
    <div class="container">
        <h2>My Job Applications</h2>
        <table class="application-table">
            <tr>
                <th>Job Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Applied At</th>
                <th>Action</th>
            </tr>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['job_title']}</td>
                            <td>{$row['company_name']}</td>
                            <td>{$row['location']}</td>
                            <td>{$row['applied_at']}</td>
                            <td>
                                <a href='view_job.php?id={$row['id']}' class='btn edit'>Approved</a>
                              </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No applications found</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
