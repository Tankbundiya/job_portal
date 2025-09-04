<?php
include '../session_check.php';
include '../db.php';
include '../header.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

$sql = "SELECT a.id, j.job_title, j.location, c.company_name, a.applied_at, a.status
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN companies c ON j.company_id = c.id
        WHERE a.jobseeker_id = $jobseeker_id
        ORDER BY a.applied_at DESC";


$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="../css/sidebar.css">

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
                        ?>
                        <tr>
                            <td><?php echo $row['job_title']; ?></td>
                            <td><?php echo $row['company_name']; ?></td>
                            <td><?php echo $row['location']; ?></td>
                            <td><?php echo $row['applied_at']; ?></td>
                            <td>
                                <?php 
                                if ($row['status'] == 'approved') {
                                    echo "<span class='btn edit'>Approved</span>";
                                } else {
                                    echo "<span class='btn pending'>Pending</span>";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>No applications found</td></tr>";
                }
                ?>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
