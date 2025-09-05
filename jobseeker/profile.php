<?php
include '../session_check.php';
include '../db.php';
include '../header.php';

if (!isset($_SESSION['jobseeker_id'])) {
  echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
  exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

// ✅ Delete profile logic
if (isset($_POST['delete'])) {
  $delete_sql = "DELETE FROM job_seekers WHERE id = $jobseeker_id";
  if ($conn->query($delete_sql)) {
    // session clear kari ne login page par mokli de
    session_destroy();
    echo "<script>alert('Profile deleted successfully'); window.location.href='../login.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error deleting profile');</script>";
  }
}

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
  echo "❌ Jobseeker not found.";
  exit();
}
?>

<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
  <?php include 'sidebar.php' ?>
  <main class="profile-content">
    <div class="profile-box">
      <h3>My Profile</h3>
      <img src="../uploads/profile_pic/<?php echo $profile_photo; ?>" alt="Profile" class="profile-pic">
      <p><strong>Full Name:</strong> <?php echo $full_name; ?></p>
      <p><strong>Email:</strong> <?php echo $email; ?></p>
      <p><strong>mobile_no:</strong> <?php echo $mobile; ?></p>
      <p><strong>Gender:</strong> <?php echo $gender; ?></p>
      <p><strong>Birth Date:</strong> <?php echo $birthdate; ?></p>
      <p><strong>Age:</strong> <?php echo $age; ?></p>
      <div class="profile-actions">
        <a href="edit_jobseeker_pro.php" class="btn edit-btn">Edit Profile</a>
        <form method="POST" style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete your profile?');">
          <button type="submit" name="delete" class="btn delete-btn">Delete Profile</button>
        </form>
      </div>

    </div>
  </main>
</div>

<?php include '../footer.php'; ?>