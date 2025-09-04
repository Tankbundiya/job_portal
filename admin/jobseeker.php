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
        <h2>Registered Job Seekers</h2>
        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action Buttons</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM job_seekers";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td><img src='../uploads/profile_pic/{$row['profile_photo']}' width='60'></td>";
                    echo "<td>{$row['full_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                     echo "<td>
                                <a href='jobseeker_action.php?id={$row['id']}&action=" . ($row['status'] == 'blocked' ? 'unblock' : 'block') . "' class='btn " . ($row['status'] == 'blocked' ? 'unblock' : 'block') . "' 
                                    onclick='return confirm(\"" . ($row['status'] == 'blocked' ? 'Unblock this job seeker?' : 'Block this job seeker?') . "\")'>
                                    " . ($row['status'] == 'blocked' ? 'Unblock' : 'Block') . "</a>                          
                          
                                <a href='jobseeker_action.php?id={$row['id']}&action=delete' class='btn delete' onclick='return confirm(\"Delete this job seeker?\")'>Delete</a>
                                <a href='view_jobseeker.php?id={$row['id']}' class='btn edit'>View</a>
                            </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?> 
