<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_name = $_POST['company_name'];
    $hr_name = $_POST['hr_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>
                alert('❌ Password and Confirm Password do not match!');
                window.history.back();
              </script>";
        exit();
    }

    $check = $conn->query("SELECT * FROM companies WHERE email='$email'");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        if ($row['status'] == 'blocked') {
            echo "<script>
                    alert('❌ This email is blocked by Admin. You cannot register again.');
                    window.location.href='login.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('❌ This email is already registered. Please login.');
                    window.location.href='login.php';
                  </script>";
            exit();
        }
    }

    // ✅ If email not found then register new
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $logo_name = $_FILES['logo']['name'];
    $logo_tmp = $_FILES['logo']['tmp_name'];
    move_uploaded_file($logo_tmp, "uploads/" . $logo_name);

    $sql = "INSERT INTO companies (company_name, hr_name, email, address, logo, password, status) 
            VALUES ('$company_name', '$hr_name', '$email', '$address', '$logo_name', '$hashed_password','active')";

    if ($conn->query($sql)) {
        echo "<script>
                alert('✅ Company Registered Successfully!');
                window.location.href = 'login.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error: " . $conn->error . "');
                window.history.back();
              </script>";
    }
}
?>




<?php include('header.php'); ?>

<div class="register-container">
  <h2>Company Registration</h2>
  <form action="company_register.php" method="POST" enctype="multipart/form-data">
    <label for="company_name">Company Name</label>
    <input type="text" id="company_name" name="company_name" required>

    <label for="hr_name">Recruiter/HR Name</label>
    <input type="text" id="hr_name" name="hr_name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="address">Company Address</label>
    <textarea id="address" name="address" rows="3" required></textarea>

    <label for="logo">Company Logo</label>
    <input type="file" id="logo" name="logo" accept="image/*" required>

    <label for="password">Password</label>
    <div style="position:relative;">
        <input type="password" id="password" name="password" required>
        <i class="fas fa-eye" id="togglePassword" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
    </div>
    <div id="passwordWarning" style="color:red; font-size:0.9em; margin-bottom:10px;"></div>

    <label for="confirm_password">Confirm Password</label>
    <div style="position:relative;">
        <input type="password" id="confirm_password" name="confirm_password" required>
        <i class="fas fa-eye" id="toggleConfirm" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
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

<?php include('footer.php'); ?>