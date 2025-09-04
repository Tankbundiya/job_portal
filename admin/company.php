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
        <h2>Registered Companies</h2>
        <table>
            <thead>
                <tr>
                    <th>Logo</th>
                    <th>Company Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM companies";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td><img src='../uploads/logo/{$row['logo']}' width='60'></td>";
                    echo "<td>{$row['company_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>" . ($row['verified'] ? 'Verified' : 'Not Verified') . "</td>";
                    echo "<td>
                            <a href='verify_company.php?id={$row['id']}&status=" . ($row['verified'] ? '0' : '1') . "' class='btn " . ($row['verified'] ? 'unverify' : 'verify') . "'>" . ($row['verified'] ? 'Unverify' : 'Verify') . "</a>
                           
                            <a href='company_action.php?id={$row['id']}&action=" . ($row['status'] == 'blocked' ? 'unblock' : 'block') . "' class='btn " . ($row['status'] == 'blocked' ? 'unblock' : 'block') . "' 
                                    onclick='return confirm(\"" . ($row['status'] == 'blocked' ? 'Unblock this job seeker?' : 'Block this job seeker?') . "\")'>
                                    " . ($row['status'] == 'blocked' ? 'Unblock' : 'Block') . "</a>                          
                          
                            <a href='company_action.php?id={$row['id']}&action=delete' class='btn delete' onclick='return confirm(\"Delete this job seeker?\")'>Delete</a>
                         
                            </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
