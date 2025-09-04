<?php
include '../session_check.php';
include '../db.php';
include '../header.php';
if (!isset($_SESSION['company_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

$company_id = $_SESSION['company_id'];
$sql = "SELECT * FROM companies WHERE id = $company_id";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $company_name = $row['company_name'];
    $recruiter_name = $row['hr_name'];
    $email = $row['email'];
    $address = $row['address'];
    $logo = $row['logo'];
} else {
    echo "❌ Company not found.";
    exit();
}
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
  <?php include 'sidebar.php'?>
  <main class="main-content">
    <div class="profile-section">
      <h3>Company Profile</h3>
      <img src="../uploads/logo/<?php echo $logo; ?>" alt="Company Logo" class="company-logo">

      <p><strong>Company Name:</strong> <?php echo $company_name; ?></p>
      <p><strong>Recruiter Name:</strong> <?php echo $recruiter_name; ?></p>
      <p><strong>Email:</strong> <?php echo $email; ?></p>
      <p><strong>Company Address:</strong> <?php echo $address; ?></p>

      <a href="edit_company_pro.php" class="edit-button">Edit Profile</a>
    </div>
  </main>
</div>

<?php include '../footer.php'; ?>
