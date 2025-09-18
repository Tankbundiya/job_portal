<?php
include 'header.php';
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $sql)) {
        header("Location: contact.php?success=1");
        exit();
    } else {
        header("Location: contact.php?error=1");
        exit();
    }
}
?>

<div class="contact-wrapper">
  <!-- Left side illustration/text -->
  <div class="contact-left">
    <h1>Welcome to Our Website</h1>
    <p>Have a question or feedback? Send us a message and we'll get back to you shortly!</p>
    <img src="image/logo.png" alt="Contact Illustration">
  </div>

  <!-- Right side form -->
  <div class="contact-right">
    <h2>Contact Us</h2>

    <?php if (isset($_GET['success'])): ?>
      <p class="success-message">✅ Your message has been submitted successfully!</p>
      <script>
          setTimeout(function(){
              window.location.href = "contact.php";
          }, 3000);
      </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <p class="error-message">❌ Something went wrong! Please try again.</p>
    <?php endif; ?>

    <form action="contact.php" method="post" autocomplete="off">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
