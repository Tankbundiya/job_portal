<?php
include '../session_check.php';
include '../db.php';
include '../header.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href = '../login.php';</script>";
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

$sql = "SELECT * FROM job_seekers WHERE id = $jobseeker_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];

    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['name'] != "") {
        $photo_name = time() . "_" . $_FILES['profile_photo']['name'];
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], "../uploads/profile_pic/".$photo_name);
    } else {
        $photo_name = $row['profile_photo'];
    }

    $update_sql = "UPDATE job_seekers SET 
        full_name='$full_name', 
        email='$email', 
        mobile='$mobile', 
        gender='$gender', 
        birthdate='$birthdate',
        profile_photo='$photo_name' 
        WHERE id=$jobseeker_id";

    mysqli_query($conn, $update_sql);

    echo "<script>alert('Profile updated successfully'); window.location.href='profile.php';</script>";
}
?>

<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="../css/comman.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
 <?php include 'sidebar.php'; ?> 
  <main class="profile-content">
    <h3>Edit Profile</h3>
    <form method="POST" enctype="multipart/form-data" class="edit-form">
        
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

        <label>Mobile</label>
        <input type="text" name="mobile" value="<?php echo $row['mobile']; ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="Male" <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
            <option value="Other" <?php if($row['gender']=='Other') echo 'selected'; ?>>Other</option>
        </select>

        <label>Birthdate</label>
        <input type="date" name="birthdate" value="<?php echo $row['birthdate']; ?>" required>

        <label>Profile Photo</label>
        <input type="file" name="profile_photo">
        <img src="../uploads/profile_pic/<?php echo $row['profile_photo']; ?>" alt="Profile" class="profile-pic-small">

        <!-- DIRECT CONFIRMATION – NO FUNCTION -->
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
