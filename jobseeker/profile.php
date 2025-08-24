<?php
include '../session_check.php';
include '../db.php';
include '../header.php';

// 🔐 Check if logged in
if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

// 🔎 Get company info from DB
$jobseeker_id = $_SESSION['jobseeker_id'];
$sql = "SELECT * FROM job_seekers WHERE id = $jobseeker_id";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $full_name = $row['full_name'];
    $email = $row['email'];
    $gender = $row['gender'];
    $birthdate = $row['birthdate'];
    $age = $row['age'];
    $profile_photo = $row['profile_photo'];
    $mobile = $row['mobile'];
} else {
    echo "❌ Company not found.";
    exit();
}
?>


<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="responsive.css">

<div class="dashboard-container">
 <?php include 'sidebar.php' ?> 
  <main class="profile-content">
    <div class="profile-box">
      <h3>My Profile</h3>
      <img src="../uploads/<?php echo $profile_photo; ?>" alt="Profile" class="profile-pic">
      <p><strong>Full Name:</strong> <?php echo $full_name; ?></p>
      <p><strong>Email:</strong> <?php echo $email; ?></p>
      <p><strong>mobile_no:</strong> <?php echo $mobile; ?></p>
      <p><strong>Gender:</strong> <?php echo $gender; ?></p>
      <p><strong>Birth Date:</strong> <?php echo $birthdate; ?></p>
      <p><strong>Age:</strong> <?php echo $age; ?></p>

      <div class="profile-buttons">
        <button class="btn edit">Edit</button>
        <button class="btn save">Save</button>
        <button class="btn delete">Delete</button>
      </div>
    </div>
  </main>
</div>

<?php include '../footer.php'; ?>
