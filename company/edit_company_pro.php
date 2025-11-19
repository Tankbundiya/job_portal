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
$row = $result->fetch_assoc();

if (isset($_POST['update_profile'])) {
    $company_name = $_POST['company_name'];
    $hr_name = $_POST['hr_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    if (isset($_FILES['logo']) && $_FILES['logo']['name'] != "") {
        $logo_name = time() . "_" . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], "../uploads/logo/".$logo_name);
    } else {
        $logo_name = $row['logo'];
    }

    $update_sql = "UPDATE companies SET company_name='$company_name', hr_name='$hr_name', email='$email', address='$address', logo='$logo_name' WHERE id=$company_id";
    mysqli_query($conn, $update_sql);
    echo "<script>alert('Profile updated successfully'); window.location.href='profile.php';</script>";
}
?>

<link rel="stylesheet" href="company.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/comman.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
 <?php include 'sidebar.php'; ?> 
  <main class="main-content">
    <h3>Edit Company Profile</h3>
    <form method="POST" enctype="multipart/form-data" class="edit-form">
        <label>Company Name</label>
        <input type="text" name="company_name" value="<?php echo $row['company_name']; ?>" required>

        <label>Recruiter Name</label>
        <input type="text" name="hr_name" value="<?php echo $row['hr_name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

        <label>Address</label>
        <textarea name="address" required><?php echo $row['address']; ?></textarea>

        <label>Logo</label>
        <input type="file" name="logo">
        <img src="../uploads/logo/<?php echo $row['logo']; ?>" alt="Logo" class="profile-pic-small">

 <button type="submit" 
                name="update_profile" 
                class="edit-button" 
                onclick="return confirm('Are you sure you want to update your profile?')">
            Update Profile
        </button>
    </form>
  </main>
</div>

<?php include '../footer.php'; ?>
