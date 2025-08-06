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

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $logo_name = $_FILES['logo']['name'];
    $logo_tmp = $_FILES['logo']['tmp_name'];
    move_uploaded_file($logo_tmp, "uploads/" . $logo_name);

    // Insert into companies table
    $sql = "INSERT INTO companies (company_name, hr_name, email, address, logo, password) 
            VALUES ('$company_name', '$hr_name', '$email', '$address', '$logo_name', '$hashed_password')";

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
    <input type="password" id="password" name="password" required>

    <label for="confirm_password">Confirm Password</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <button type="submit">Register</button>
  </form>
</div>

<?php include('footer.php'); ?>