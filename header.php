<?php
include 'session_check.php';
$isLoggedIn = isset($_SESSION['jobseeker_id']) || isset($_SESSION['company_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Portal</title>
  <link rel="shortcut icon" href="/job_portal/image/logo.png" type="image/png">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="/job_portal/css/style.css">
  <link rel="stylesheet" href="/job_portal/css/responsive.css">
</head>

<body>
  <header class="site-header">
    <div class="logo">
      <img src="/job_portal/image/logo2.png" alt="Online Job Portal Logo" />
      <span>Welcome to Job Portal</span>
    </div>

    <nav>
      <a href="/job_portal/index.php">Home</a>
      <a href="index.php#about">About Us</a>
      <a href="/job_portal/contact.php">Contact</a>
      <?php if (isset($_SESSION['jobseeker_id'])): ?>
        <a href="/job_portal/jobseeker/profile.php">Profile</a>

      <?php elseif (isset($_SESSION['company_id'])): ?>
        <a href="/job_portal/company/profile.php">Profile</a>

      <?php elseif (isset($_SESSION['admin_id'])): ?>
        <a href="/job_portal/admin/dashboard.php">Profile</a>

      <?php else: ?>
        <a href="/job_portal/login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <script>
    let lastScrollTop = 0;
    let header = document.querySelector("header");

    window.addEventListener("scroll", function () {
      let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

      if (scrollTop > lastScrollTop) {
        header.style.top = "-100px"; // header height jitlu set karo
      } else {
        header.style.top = "0";
      }
      lastScrollTop = scrollTop;
    });
  </script>