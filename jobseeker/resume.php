<?php
include '../session_check.php';
include '../header.php';
include '../db.php';

if (!isset($_SESSION['jobseeker_id'])) {
    echo "<script>alert('Please login first'); window.location.href='../login.php';</script>";
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];
$resumeData = null;

$sql = "SELECT * FROM resumes WHERE jobseeker_id='$jobseeker_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $resumeData = mysqli_fetch_assoc($result);
}
?>


<link rel="stylesheet" href="responsive.css">
<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="../css/sidebar.css">

<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h2 class="page-title">My Resume</h2>
<?php if (isset($_SESSION['success'])): ?>
            <div class="alert success">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']); // refresh pachi gayab
                ?>
            </div>
        <?php endif; ?>

<form action="resume2.php" method="post" enctype="multipart/form-data" class="resume-form" autocomplete="off">

    <!-- Hidden Resume ID -->
    <?php if ($resumeData): ?>
        <input type="hidden" name="resume_id" value="<?php echo $resumeData['id']; ?>">
    <?php endif; ?>

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" <?php echo ($resumeData && isset($resumeData['name'])) ? 'readonly' : 'required'; ?> 
               value="<?php echo $resumeData ? htmlspecialchars($resumeData['name']) : ''; ?>">
    </div>

    <div class="form-group">
        <label>E-Mail</label>
        <input type="email" name="email" <?php echo ($resumeData && isset($resumeData['email'])) ? 'readonly' : 'required'; ?> 
               value="<?php echo $resumeData ? htmlspecialchars($resumeData['email']) : ''; ?>">
    </div>

    <div class="form-group">
        <label>Education</label>
        <textarea name="education" required><?php echo $resumeData ? htmlspecialchars($resumeData['education']) : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label>Work Experience</label>
        <textarea name="experience" required><?php echo $resumeData ? htmlspecialchars($resumeData['experience']) : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label>Skills</label>
        <input type="text" name="skills" required value="<?php echo $resumeData ? htmlspecialchars($resumeData['skills']) : ''; ?>">
    </div>

    <div class="form-group">
        <label>Project Details</label>
        <textarea name="projects"><?php echo $resumeData ? htmlspecialchars($resumeData['projects']) : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label>Upload Document</label>
        <input type="file" name="resume_file" accept="application/pdf" <?php echo $resumeData ? '' : 'required'; ?>>
        <?php if ($resumeData && $resumeData['resume_file']) { ?>
            <p>📂 Current File:
                <a href="../uploads/resumes/<?php echo $resumeData['resume_file']; ?>" target="_blank">View</a>
            </p>
        <?php } ?>
    </div>

    <div class="form-actions">
        <button type="submit" name="update" class="btn update-btn">Update</button>
        <button type="submit" name="upload" class="btn upload-btn">Upload</button>
        <button type="submit" name="delete" class="btn delete-btn">Delete</button>
    </div>
</form>

    </div>
</div>

<?php include '../footer.php'; ?>