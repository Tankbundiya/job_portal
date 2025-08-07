<?php
include '../header.php';
include '../db.php';
?>

<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="responsive.css">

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
                    echo "<td><img src='../uploads/{$row['logo']}' width='60'></td>";
                    echo "<td>{$row['company_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>" . ($row['verified'] ? 'Verified' : 'Not Verified') . "</td>";
                    echo "<td>
                            <a href='verify_company.php?id={$row['id']}&status=" . ($row['verified'] ? '0' : '1') . "' class='btn " . ($row['verified'] ? 'unverify' : 'verify') . "'>" . ($row['verified'] ? 'Unverify' : 'Verify') . "</a>
                            <a href='edit_company.php?id={$row['id']}' class='btn block'>Block</a>
                            <a href='delete_company.php?id={$row['id']}' class='btn delete' onclick='return confirm(\"Delete this company?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
