<?php
 include 'session_check.php';
 include 'db.php';


// if (isset($_SESSION['jobseeker_id'])) {
//     header("Location: jobseeker/profile.php");
//     exit();
// } elseif (isset($_SESSION['company_id'])) {
//     header("Location: company/profile.php");
//     exit();
// } elseif (isset($_SESSION['admin_id'])) {
//     header("Location: admin/dashboard.php");
//     exit();
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password_input = $_POST['password'];
    $loginType = $_POST['login'];

    if ($loginType == "Job Seekers") {
       
        $sql = "SELECT * FROM job_seekers WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            if ($row['status'] == 'blocked') {
                echo "<script>alert('❌ Your account has been blocked. Please contact admin.'); window.location.href='login.php';</script>";
                exit();
            }    
    }

    } elseif ($loginType == "Company") {
         $sql = "SELECT * FROM companies WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            if ($row['status'] == 'blocked') {
                echo "<script>alert('❌ Your company account has been blocked. Please contact admin.'); window.location.href='login.php';</script>";
                exit();
            }    
        }
    } elseif ($loginType == "Admin") {
        $sql = "SELECT * FROM admins WHERE email='$email'";
    }

    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $validLogin = false;

        if ($loginType == "Admin") {
            if ($password_input === $row['password']) {
                $validLogin = true;
            }
        } else {
            if (password_verify($password_input, $row['password'])) {
                $validLogin = true;
            }
        }

        if ($validLogin) {
            if ($loginType == "Job Seekers") {
                $_SESSION['jobseeker_id'] = $row['id'];
                echo "<script>alert('✅ Login Successful!'); window.location.href = 'jobseeker/profile.php';</script>";
            } elseif ($loginType == "Company") {
                $_SESSION['company_id'] = $row['id'];
                echo "<script>alert('✅ Login Successful!'); window.location.href = 'company/profile.php';</script>";
            } elseif ($loginType == "Admin") {
                $_SESSION['admin_id'] = $row['id'];
                echo "<script>alert('✅ Admin Login Successful!'); window.location.href = 'admin/dashboard.php';</script>";
            }
        } else {
            echo "<script>alert('❌ Invalid password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('❌ Email not found.'); window.history.back();</script>";
    }
}
?>

<?php include 'header.php'; ?>
<?php
if (isset($_GET['timeout'])) {
    echo "<script>alert('Please login again.');</script>";
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="login-container">
  <h2>Login Page</h2>
  <form action="#" method="post" enctype="multipart/form-data">

    <label for="login">Login As</label>
    <select id="login" name="login" required>
      <option value="Job Seekers">Job Seeker</option>
      <option value="Company">Company</option>
      <option value="Admin">Admin</option> 
    </select>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Enter Email address" required autofocus>

<div class="password-container">
  <label for="password">Password</label>
  <input type="password" id="password" name="password" placeholder="Enter password" required>
          <i class="fas fa-eye" id="togglePassword" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
</div>

<script src="password_validation.js"></script>

    <button type="submit">Sign In</button>
  </form>

  <p class="register-link">
    Don't have an account? Register as
    <a href="company_register.php">Company</a> or
    <a href="jobseeker_register.php">Job Seeker</a>
  </p>
</div>

<?php include 'footer.php'; ?>
