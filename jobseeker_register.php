<?php
include 'db.php';

$password_error = "";
$confirm_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['full_name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $gender = $_POST['gender'];
  $birthdate = $_POST['birthdate'];
  $age = $_POST['age'];

  if (!preg_match('/^\d{10}$/', $mobile)) {
    echo "<script>alert('❌ Invalid Mobile Number. Enter 10 digits only.'); window.history.back();</script>";
    exit();
  }

  $checkEmail = "SELECT * FROM job_seekers WHERE email='$email'";
  $result = $conn->query($checkEmail);

  if ($result->num_rows > 0) {
    echo "<script>
                alert('❌ This Email is already registered! Please use another email.');
                window.history.back();
              </script>";
    exit();
  }

  if (empty($password_error) && empty($confirm_error)) {

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $photo_name = $_FILES['profile_photo']['name'];
    $photo_tmp = $_FILES['profile_photo']['tmp_name'];
    move_uploaded_file($photo_tmp, "uploads/profile_pic/" . $photo_name);

    $sql = "INSERT INTO job_seekers (full_name, email, mobile, password, gender, birthdate, age, profile_photo, status) 
                VALUES ('$name', '$email', '$mobile', '$hashed_password', '$gender', '$birthdate', '$age', '$photo_name','active')";

    if ($conn->query($sql)) {
      echo "<script>alert('✅ Registered Successfully!'); window.location.href='login.php';</script>";
    } else {
      echo "<script>alert('❌ Error: " . $conn->error . "'); window.history.back();</script>";
    }
  }
}
?>

<?php include 'header.php'; ?>

<div class="register-container">
  <h2>Job Seekers Registration</h2>
  <form action="jobseeker_register.php" method="post" enctype="multipart/form-data" autocomplete="off">

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" required >

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="mobile">Mobile Number</label>
    <input type="text" id="mobile" name="mobile" pattern="\d{10}" title="Please enter exactly 10 digits" maxlength="10"
      required>

    <label for="gender">Gender</label>
    <select id="gender" name="gender" required>
      <option value="">Select</option>
      <option value="male">Male</option>
      <option value="female">Female</option>
    </select>

    <form>
      <label for="dob">Birth Date:</label>
      <input type="date" id="dob" name="dob">

      <br><br>
      <label for="age">Age:</label>
      <input type="text" id="age" name="age" readonly>
    </form>

    <script>
      document.getElementById("dob").addEventListener("change", function () {
        let dob = new Date(this.value);
        let today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        let monthDiff = today.getMonth() - dob.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
          age--;
        }

        if (!isNaN(age)) {
          document.getElementById("age").value = age;
        } else {
          document.getElementById("age").value = "";
        }
      });
    </script>

    <label for="profile_photo">Profile Photo</label>
    <input type="file" id="profile_photo" name="profile_photo" accept="image/*" required>

    <label for="password">Password</label>
    <div style="position:relative;">
      <input type="password" id="password" name="password" required>
      <i class="fas fa-eye" id="togglePassword"
        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
    </div>
    <div id="passwordWarning" style="color:red; font-size:0.9em; margin-bottom:10px;"></div>

    <label for="confirm_password">Confirm Password</label>
    <div style="position:relative;">
      <input type="password" id="confirm_password" name="confirm_password" required>
      <i class="fas fa-eye" id="toggleConfirm"
        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
    </div>
    <div id="confirmWarning" style="color:red; font-size:0.9em; margin-bottom:10px;"></div>

    <button type="submit">Register</button>
  </form>
  <script src="password_validation.js"></script>

  <p class="register-link">
    you already have a account?
    <a href="login.php">sign in</a>
  </p>
</div>

<?php include 'footer.php'; ?>