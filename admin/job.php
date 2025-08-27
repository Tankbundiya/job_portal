<?php
include '../header.php';
include '../db.php';
include '../session_check.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();  
}
?>


<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="responsive.css">

<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h2>Posted Jobs</h2>
        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company Name</th>
                    <th>Location</th>
                    <th>Posted On</th>
                    <th>Action Buttons</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT jobs.id, jobs.job_title, jobs.location, jobs.created_at, companies.company_name
                FROM jobs
                INNER JOIN companies ON jobs.company_id = companies.id
                ORDER BY jobs.created_at DESC";

                $result = mysqli_query($conn, $sql);
  
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['job_title']}</td>";
                        echo "<td>{$row['company_name']}</td>";
                        echo "<td>{$row['location']}</td>";
                        echo "<td>" . date('d-M-Y', strtotime($row['created_at'])) . "</td>";
                        echo "<td>
                                <a href='view_job.php?id={$row['id']}' class='btn edit'>View</a>
                                <a href='delete_job.php?id={$row['id']}' class='btn delete' onclick='return confirm(\"Delete this job?\")'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No jobs posted yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
